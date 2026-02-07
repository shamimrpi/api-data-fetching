@extends('layouts.app')

@section('title', 'User Details - ' . $userDetails['name'])

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
                    <li class="breadcrumb-item active">{{ $userDetails['name'] }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <!-- Profile Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-person-circle"></i> Profile</h6>
                </div>
                <div class="card-body text-center">
                    <div class="avatar-lg bg-primary rounded-circle text-white d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 80px; height: 80px; font-size: 32px;">
                        {{ strtoupper(substr($userDetails['name'], 0, 1)) }}
                    </div>
                    <h4>{{ $userDetails['name'] }}</h4>
                   
                    <p class="text-muted">{{ $userDetails['username'] }}</p>
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <i class="bi bi-envelope me-2"></i>
                            <a href="mailto:{{ $userDetails['email'] }}">{{ $userDetails['email'] }}</a>
                        </div>
                        <div class="list-group-item">
                            <i class="bi bi-telephone me-2"></i>
                            {{ $userDetails['phone'] ?? 'N/A' }}
                        </div>
                        <div class="list-group-item">
                            <i class="bi bi-link-45deg me-2"></i>
                            @if($userDetails['website'])
                                <a href="http://{{ $userDetails['website'] }}" target="_blank">{{ $userDetails['website'] }}</a>
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <!-- Company Info -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-building"></i> Company</h6>
                </div>
                <div class="card-body">
                    @if(!empty($userDetails['company']['name']))
                        <h5>{{ $userDetails['company']['name'] }}</h5>
                        @if(!empty($userDetails['company']['catchPhrase']))
                            <p class="text-muted">
                                <i class="bi bi-quote"></i> {{ $userDetails['company']['catchPhrase'] }}
                            </p>
                        @endif
                        @if(!empty($userDetails['company']['bs']))
                            <p><small class="text-muted">{{ $userDetails['company']['bs'] }}</small></p>
                        @endif
                    @else
                        <p class="text-muted">No company information</p>
                    @endif
                </div>
            </div>

            <!-- Address Info -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-geo-alt"></i> Address</h6>
                </div>
                <div class="card-body">
                    @if(!empty($userDetails['address']['street']))
                        <address>
                            <strong>{{ $userDetails['address']['street'] }}</strong><br>
                            @if(!empty($userDetails['address']['suite']))
                                {{ $userDetails['address']['suite'] }}<br>
                            @endif
                            {{ $userDetails['address']['city'] ?? '' }}, {{ $userDetails['address']['zipcode'] ?? '' }}
                        </address>
                        
                        @if(!empty($userDetails['address']['geo']['lat']) && !empty($userDetails['address']['geo']['lng']))
                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="bi bi-geo"></i> Coordinates: 
                                    {{ $userDetails['address']['geo']['lat'] }}, {{ $userDetails['address']['geo']['lng'] }}
                                </small>
                            </div>
                        @endif
                    @else
                        <p class="text-muted">No address information</p>
                    @endif
                </div>
            </div>

            <!-- Metadata -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Metadata</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td>ID:</td>
                                    <td><strong>{{ $userDetails['id'] }}</strong></td>
                                </tr>
                                <tr>
                                    <td>API ID:</td>
                                    <td>{{ $userDetails['api_id'] }}</td>
                                </tr>
                                <tr>
                                    <td>Created:</td>
                                    <td>{{ \Carbon\Carbon::parse($userDetails['created_at'])->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <td>Updated:</td>
                                    <td>{{ \Carbon\Carbon::parse($userDetails['updated_at'])->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td>Database ID:</td>
                                    <td><code>{{ $userDetails['id'] }}</code></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="row mt-4">
        <div class="col-md-12">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Users List
            </a>
        </div>
    </div>
</div>
@endsection