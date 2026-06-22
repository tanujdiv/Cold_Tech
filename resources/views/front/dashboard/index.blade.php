@extends('front.layouts.app')

@section('content')

    <h2 class="mb-4">

        My Dashboard

    </h2>

    <div class="row">

        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-body text-center">

                    <h5>Total Orders</h5>

                    <h1>

                        {{ $totalOrders }}

                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-body text-center">

                    <h5>Pending Orders</h5>

                    <h1>

                        {{ $pendingOrders }}

                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-body text-center">

                    <h5>Completed Orders</h5>

                    <h1>

                        {{ $completedOrders }}

                    </h1>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-5">

        <div class="col-md-3">

            <div class="list-group">

                <a href="{{ route('customer.dashboard') }}" class="list-group-item">

                    Dashboard

                </a>

                <a href="{{ route('orders.index') }}" class="list-group-item">

                    My Orders

                </a>

                <a href="{{ route('profile.edit') }}" class="list-group-item">

                    My Profile

                </a>

            </div>

        </div>

        <div class="col-md-9">

            <div class="card">

                <div class="card-body">

                    <h4>

                        Welcome,
                        {{ auth()->user()->name }}

                    </h4>

                    <p>

                        Manage your account and orders here.

                    </p>

                </div>

            </div>

        </div>

    </div>

@endsection