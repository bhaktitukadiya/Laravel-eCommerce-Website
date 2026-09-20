<?php

use App\Models\ContactMessage;
use App\Models\ContactReply;
use App\Models\User;
use Spatie\Permission\Models\Role;

test('visitor can submit contact inquiry from contact page', function () {
    $response = $this->post(route('pages.contact.submit'), [
        'name' => 'Aditya Roy',
        'email' => 'aditya@example.com',
        'phone' => '+1234567890',
        'subject' => 'Size Exchange Inquiry',
        'message' => 'Hello, I would like to exchange my jacket for size L.',
    ]);

    $response->assertSessionHas('success');

    $message = ContactMessage::where('email', 'aditya@example.com')->first();
    expect($message)->not->toBeNull();
    expect($message->subject)->toBe('Size Exchange Inquiry');
    expect($message->status)->toBe('new');
    expect($message->is_read)->toBeFalse();

    $reply = ContactReply::where('contact_message_id', $message->id)->first();
    expect($reply)->not->toBeNull();
    expect($reply->sender_type)->toBe('customer');
    expect($reply->message)->toBe('Hello, I would like to exchange my jacket for size L.');
});

test('admin can view contact inquiries list', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $msg = ContactMessage::create([
        'name' => 'Sarah Connor',
        'email' => 'sarah@example.com',
        'subject' => 'Delivery Timeline',
        'message' => 'When will my shipment arrive?',
        'status' => 'new',
        'is_read' => false,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.contact-messages.index'));
    $response->assertStatus(200);
    $response->assertSee('Delivery Timeline');
    $response->assertSee('Sarah Connor');
});

test('admin can view conversation thread and reply to customer', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $msg = ContactMessage::create([
        'name' => 'Michael Scott',
        'email' => 'michael@dundermifflin.com',
        'subject' => 'Bulk Order Inquiry',
        'message' => 'Can I get a discount for 100 shirts?',
        'status' => 'new',
        'is_read' => false,
    ]);

    ContactReply::create([
        'contact_message_id' => $msg->id,
        'sender_type' => 'customer',
        'sender_name' => 'Michael Scott',
        'sender_email' => 'michael@dundermifflin.com',
        'message' => 'Can I get a discount for 100 shirts?',
    ]);

    // Admin views conversation (marks as read)
    $viewResponse = $this->actingAs($admin)->get(route('admin.contact-messages.show', $msg->id));
    $viewResponse->assertStatus(200);
    $viewResponse->assertSee('Bulk Order Inquiry');

    $msg->refresh();
    expect($msg->is_read)->toBeTrue();

    // Admin sends reply
    $replyResponse = $this->actingAs($admin)->post(route('admin.contact-messages.reply', $msg->id), [
        'message' => 'Yes Michael, we can offer a 20% bulk corporate discount.',
        'status' => 'replied',
    ]);

    $replyResponse->assertRedirect(route('admin.contact-messages.show', $msg->id));

    $msg->refresh();
    expect($msg->status)->toBe('replied');
    expect($msg->replies()->count())->toBe(2);

    $adminReply = ContactReply::where('contact_message_id', $msg->id)->where('sender_type', 'admin')->first();
    expect($adminReply)->not->toBeNull();
    expect($adminReply->sender_type)->toBe('admin');
    expect($adminReply->message)->toBe('Yes Michael, we can offer a 20% bulk corporate discount.');
});

test('customer can view conversation thread and post follow up reply in account portal', function () {
    $customerRole = Role::firstOrCreate(['name' => 'Customer']);
    $customer = User::factory()->create();
    $customer->assignRole($customerRole);

    $msg = ContactMessage::create([
        'user_id' => $customer->id,
        'name' => $customer->name,
        'email' => $customer->email,
        'subject' => 'Styling Consultation',
        'message' => 'Do you have accessories matching navy blue suits?',
        'status' => 'replied',
        'is_read' => true,
    ]);

    ContactReply::create([
        'contact_message_id' => $msg->id,
        'user_id' => $customer->id,
        'sender_type' => 'customer',
        'sender_name' => $customer->name,
        'sender_email' => $customer->email,
        'message' => 'Do you have accessories matching navy blue suits?',
    ]);

    // Customer views conversation
    $res = $this->actingAs($customer)->get(route('customer.messages.show', $msg->id));
    $res->assertStatus(200);
    $res->assertSee('Styling Consultation');

    // Customer posts follow-up
    $replyRes = $this->actingAs($customer)->post(route('customer.messages.reply', $msg->id), [
        'message' => 'Thank you! Could you please share the direct links?',
    ]);

    $replyRes->assertRedirect(route('customer.messages.show', $msg->id));

    $msg->refresh();
    expect($msg->status)->toBe('in_progress');
    expect($msg->is_read)->toBeFalse(); // Flags admin that customer replied
    expect($msg->replies()->count())->toBe(2);
});

test('admin can update inquiry status and delete conversation', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $msg = ContactMessage::create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'subject' => 'Return Request',
        'message' => 'I want to return item.',
        'status' => 'new',
        'is_read' => false,
    ]);

    // Update status
    $statusRes = $this->actingAs($admin)->patch(route('admin.contact-messages.status', $msg->id), [
        'status' => 'closed',
    ]);
    $statusRes->assertSessionHas('success');
    $msg->refresh();
    expect($msg->status)->toBe('closed');

    // Delete thread
    $deleteRes = $this->actingAs($admin)->delete(route('admin.contact-messages.destroy', $msg->id));
    $deleteRes->assertRedirect(route('admin.contact-messages.index'));
    expect(ContactMessage::find($msg->id))->toBeNull();
});
