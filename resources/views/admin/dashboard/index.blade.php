@extends('admin.layouts.master')

@section('title') Dashboard @endsection

@section('content')

    <div class="row">
        <div class="col-md-3">
            <div class="card card-box bg-primary text-white">
                <div class="card-body">
                    <h5>Total Orders</h5>
                    <h2>150</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg-success text-white">
                <div class="card-body">
                    <h5>Total Products</h5>
                    <h2>80</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg-warning text-white">
                <div class="card-body">
                    <h5>Customers</h5>
                    <h2>250</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-box bg-danger text-white">
                <div class="card-body">
                    <h5>Revenue</h5>
                    <h2>$12500</h2>
                </div>
            </div>
        </div>

    </div>

@endsection
