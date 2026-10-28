
@extends('layouts.apprp')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2 class="font-weight-bold text-dark mb-1">User Details</h2>
            <p class="text-muted mb-0">
                View user information and assigned roles.
            </p>
        </div>

        <a href="{{ route('users.index') }}"
           class="btn btn-outline-primary rounded-pill px-4">
            <i class="fa fa-arrow-left mr-2"></i>
            Back to Users
        </a>
    </div>

    {{-- User Profile Card --}}
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            <div class="card border-0 shadow-sm rounded-lg overflow-hidden">

                {{-- Card Header --}}
                <div class="px-4 py-4 text-white"
                     style="background: linear-gradient(135deg, #0f2d59, #1d4e89);">

                    <div class="d-flex align-items-center flex-wrap">

                        <div class="d-flex align-items-center justify-content-center rounded-circle mr-3 mb-2 mb-sm-0"
                             style="width: 68px; height: 68px; background: rgba(255,255,255,0.15); font-size: 28px;">
                            <i class="fa fa-user"></i>
                        </div>

                        <div>
                            <h4 class="font-weight-bold mb-1">
                                {{ $user->name }}
                            </h4>
                            <p class="mb-0" style="opacity: 0.85;">
                                User Profile
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Card Body --}}
                <div class="card-body p-3 p-md-4">

                    <h5 class="font-weight-bold text-dark mb-4">
                        <i class="fa fa-info-circle text-primary mr-2"></i>
                        Personal Information
                    </h5>

                    <div class="row">

                        {{-- Name --}}
                        <div class="col-12 col-md-6 mb-4">
                            <div class="p-3 h-100 rounded border">
                                <div class="text-muted small mb-2">
                                    <i class="fa fa-user mr-2"></i>
                                    Full Name
                                </div>

                                <div class="font-weight-bold text-dark text-break">
                                    {{ $user->name ?: 'Not provided' }}
                                </div>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-12 col-md-6 mb-4">
                            <div class="p-3 h-100 rounded border">
                                <div class="text-muted small mb-2">
                                    <i class="fa fa-envelope mr-2"></i>
                                    Email Address
                                </div>

                                <div class="font-weight-bold text-dark text-break">
                                    {{ $user->email ?: 'Not provided' }}
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Roles --}}
                    <div class="mb-3">
                        <h5 class="font-weight-bold text-dark mb-3">
                            <i class="fa fa-shield text-primary mr-2"></i>
                            Assigned Roles
                        </h5>

                        <div class="p-3 rounded border">
                            @php
                                $roles = $user->getRoleNames();
                            @endphp

                            @forelse($roles as $role)
                                <span class="badge badge-success px-3 py-2 mr-2 mb-2"
                                      style="font-size: 13px; font-weight: 500;">
                                    <i class="fa fa-check-circle mr-1"></i>
                                    {{ $role }}
                                </span>
                            @empty
                                <span class="text-muted">
                                    No roles assigned to this user.
                                </span>
                            @endforelse
                        </div>
                    </div>

                </div>

                {{-- Card Footer --}}
                <div class="card-footer bg-white border-top px-4 py-3">
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('users.index') }}"
                           class="btn btn-primary rounded-pill px-4">
                            <i class="fa fa-arrow-left mr-2"></i>
                            Back to Users
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>
@endsection
