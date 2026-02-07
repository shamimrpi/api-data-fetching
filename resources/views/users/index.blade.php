@extends('layouts.app')

@section('title', 'Users List')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="stats-card">
            <h4><i class="bi bi-graph-up"></i> System Statistics</h4>
            <div class="row">
                <div class="col-md-4">
                    <h5>Total Users</h5>
                    <h2>{{ $total_users }}</h2>
                </div>
                <div class="col-md-4">
                    <h5>Last Updated</h5>
                    <p>{{ $last_updated ?? 'Never' }}</p>
                </div>
                <div class="col-md-4">
                    <h5>Actions</h5>
                    <a href="{{ route('users.fetch') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-cloud-download"></i> Fetch New Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <h5 class="mb-0"><i class="bi bi-people"></i> Users List</h5>
            </div>
            <div class="col-md-6">
                <form action="{{ route('users.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by name, email, or username..."
                        value="{{ request('search') }}">
                    <select name="per_page" class="form-control me-2" style="width: auto;">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary ms-2">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </form>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>
                            <a href="{{ route('users.index', array_merge(request()->except(['sort_by', 'sort_order']), [
                                'sort_by' => 'id',
                                'sort_order' => request('sort_by') == 'id' && request('sort_order') == 'asc' ? 'desc' : 'asc'
                            ])) }}">
                                ID
                                @if(request('sort_by') == 'id')
                                <i class="bi bi-arrow-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('users.index', array_merge(request()->except(['sort_by', 'sort_order']), [
                                'sort_by' => 'name',
                                'sort_order' => request('sort_by') == 'name' && request('sort_order') == 'asc' ? 'desc' : 'asc'
                            ])) }}">
                                Name
                                @if(request('sort_by') == 'name')
                                <i class="bi bi-arrow-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>City</th>
                        <th>Website</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($processedUsers as $user)
                    <tr>
                        <td>
                            <span class="badge bg-secondary">#{{ $user['id'] }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                              
                                <div>
                                    <strong class="d-block">{{ $user['name'] }}</strong>
                                    <small class="text-muted">{{ $user['username'] }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            {{ $user['username'] }}
                        </td>
                        <td>
                            <a href="mailto:{{ $user['email'] }}" class="text-decoration-none" title="Send email">
                                <i class="bi bi-envelope me-1"></i>
                                {{ Str::limit($user['email'], 25) }}
                            </a>
                        </td>
                        <td>
                            @if($user['phone'])
                            <span class="badge bg-light text-dark" title="{{ $user['phone'] }}">
                                <i class="bi bi-telephone me-1"></i>
                                {{ Str::limit($user['phone'], 15) }}
                            </span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if(!empty($user['company']['name']))
                            <div class="company-cell">
                                <strong class="d-block" title="{{ $user['company']['name'] }}">
                                    <i class="bi bi-building me-1"></i>
                                    {{ Str::limit($user['company']['name'], 25) }}
                                </strong>
                                @if(!empty($user['company']['catchPhrase']))
                                <small class="text-muted d-block" title="{{ $user['company']['catchPhrase'] }}">
                                    <i class="bi bi-quote"></i> {{ Str::limit($user['company']['catchPhrase'], 30) }}
                                </small>
                                @endif
                            </div>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if(!empty($user['address']['city']))
                            <div class="city-cell">
                                <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $user['address']['city'] }}
                                </span>
                                @if(!empty($user['address']['street']))
                                <small class="text-muted d-block" title="{{ $user['address']['street'] }}">
                                    <i class="bi bi-house"></i> {{ Str::limit($user['address']['street'], 20) }}
                                </small>
                                @endif
                            </div>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($user['website'])
                            <a href="http://{{ $user['website'] }}" target="_blank"
                                class="badge bg-primary bg-opacity-10 text-primary text-decoration-none"
                                title="Visit website">
                                <i class="bi bi-link-45deg"></i>
                                {{ Str::limit($user['website'], 15) }}
                            </a>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('users.show', $user['id']) }}"
                                    class="btn btn-outline-primary"
                                    title="View Details"
                                    data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-people display-1 text-muted"></i>
                                <h5 class="mt-3">No users found</h5>
                                <p class="text-muted">
                                    @if(request()->anyFilled(['search', 'city', 'company']))
                                    Try changing your filters or search terms
                                    @else
                                    No users in database. Try fetching data first.
                                    @endif
                                </p>
                                <a href="{{ route('users.fetch') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-cloud-download"></i> Fetch Data
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
            </div>
            <div>
                {{ $users->appends(request()->except('page'))->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@endsection

@section('scripts')


<style>
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .avatar-sm {
        font-weight: bold;
    }
    
    .company-cell, .city-cell {
        max-width: 200px;
        word-wrap: break-word;
    }
    
    .empty-state {
        opacity: 0.7;
    }
    
    .table tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .badge {
        font-size: 0.75em;
    }
</style>
@endsection