<?php

use App\Models\Coupon;

test('percentage coupon calculates discount correctly with max limit', function () {
    $coupon = Coupon::create([
        'code' => 'TEST20',
        'discount_type' => 'percent',
        'discount_value' => 20,
        'min_purchase' => 50,
        'max_discount' => 30,
        'status' => true,
    ]);

    expect($coupon->isValid(100))->toBeTrue();
    // 20% of 100 is 20
    expect($coupon->calculateDiscount(100))->toEqual(20.0);

    // 20% of 200 is 40, but capped at max_discount 30
    expect($coupon->calculateDiscount(200))->toEqual(30.0);
});

test('fixed coupon calculates discount correctly', function () {
    $coupon = Coupon::create([
        'code' => 'FIXED15',
        'discount_type' => 'fixed',
        'discount_value' => 15,
        'min_purchase' => 30,
        'status' => true,
    ]);

    expect($coupon->isValid(50))->toBeTrue();
    expect($coupon->calculateDiscount(50))->toEqual(15.0);
});

test('coupon is invalid if cart total is below min purchase', function () {
    $coupon = Coupon::create([
        'code' => 'MIN100',
        'discount_type' => 'percent',
        'discount_value' => 10,
        'min_purchase' => 100,
        'status' => true,
    ]);

    expect($coupon->isValid(45))->toBeFalse();
    expect($coupon->calculateDiscount(45))->toEqual(0.0);
});
