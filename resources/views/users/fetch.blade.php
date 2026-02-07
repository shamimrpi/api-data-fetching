@extends('layouts.app')

@section('title', 'Fetch Data')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-cloud-download"></i> Fetch Data from API</h5>
            </div>
            
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle"></i> Information</h6>
                    <p class="mb-0">
                        This will fetch user data from JSONPlaceholder API and store it in your local database.
                        The process might take some time depending on your internet connection and the amount of data.
                    </p>
                </div>

                <form id="fetchForm" method="POST" action="#">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Chunk Size</label>
                        <select name="chunk_size" class="form-control">
                            <option value="50">50 records per request</option>
                            <option value="100" selected>100 records per request</option>
                            <option value="200">200 records per request</option>
                            <option value="500">500 records per request</option>
                        </select>
                        <div class="form-text">
                            Smaller chunk sizes are better for slow connections.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Processing Method</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="method" id="sync" value="sync" checked>
                            <label class="form-check-label" for="sync">
                                <strong>Synchronous</strong> - Process immediately (might be slower)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="method" id="async" value="async">
                            <label class="form-check-label" for="async">
                                <strong>Asynchronous</strong> - Process in background (requires queue worker)
                            </label>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <h6><i class="bi bi-exclamation-triangle"></i> Important</h6>
                        <ul class="mb-0">
                            <li>Existing data will be updated, not replaced</li>
                            <li>For async processing, make sure queue worker is running</li>
                            <li>Process might take 1-2 minutes to complete</li>
                        </ul>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary btn-lg" onclick="startFetching()">
                            <i class="bi bi-play-circle"></i> Start Fetching Data
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Users List
                        </a>
                    </div>
                </form>

                <div id="progressContainer" class="mt-4" style="display: none;">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Fetching Progress</h6>
                        </div>
                        <div class="card-body">
                            <div class="progress mb-3" style="height: 25px;">
                                <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" 
                                     role="progressbar" style="width: 0%"></div>
                            </div>
                            <div id="progressText" class="text-center"></div>
                            <div id="errorMessage" class="alert alert-danger mt-3" style="display: none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function startFetching() {
        const chunkSize = document.querySelector('select[name="chunk_size"]').value;
        const method = document.querySelector('input[name="method"]:checked').value;
        
        // Show progress container
        document.getElementById('progressContainer').style.display = 'block';
        document.getElementById('progressBar').style.width = '0%';
        document.getElementById('progressText').innerHTML = 'Starting...';
        
        // Make API call
        fetch('/api/fetch-data', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                chunk_size: chunkSize,
                method: method
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateProgress(data);
            } else {
                showError(data.message || 'An error occurred');
            }
        })
        .catch(error => {
            showError('Network error: ' + error.message);
        });
    }
    
    function updateProgress(data) {
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        
        if (data.progress) {
            progressBar.style.width = data.progress + '%';
            progressText.innerHTML = data.message;
            
            if (data.progress < 100) {
                // Continue polling
                setTimeout(() => {
                    fetch('/api/fetch-progress')
                        .then(response => response.json())
                        .then(data => updateProgress(data));
                }, 1000);
            } else {
                progressText.innerHTML = 'Complete! Redirecting...';
                setTimeout(() => {
                    window.location.href = "{{ route('users.index') }}";
                }, 2000);
            }
        }
    }
    
    function showError(message) {
        document.getElementById('errorMessage').style.display = 'block';
        document.getElementById('errorMessage').innerHTML = message;
    }
</script>
@endsection