@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Website Generation Form -->
    <div class="col-lg-4 mb-4">
        <div class="card p-4">
            <h4 class="fw-bold mb-3">Generate Website</h4>
            <p class="text-muted small mb-4">Fill in your business details and let AI do the magic.</p>
            
            <form action="{{ route('websites.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="business_name" class="form-label fw-semibold">Business Name</label>
                    <input type="text" name="business_name" id="business_name" class="form-control @error('business_name') is-invalid @enderror" value="{{ old('business_name') }}" placeholder="e.g. Pizza Palace" required>
                    @error('business_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="business_type" class="form-label fw-semibold">Business Type</label>
                    <select name="business_type" id="business_type" class="form-select @error('business_type') is-invalid @enderror" required>
                        <option value="" disabled selected>Select business type</option>
                        <option value="Restaurant" {{ old('business_type') == 'Restaurant' ? 'selected' : '' }}>Restaurant</option>
                        <option value="Tech Startup" {{ old('business_type') == 'Tech Startup' ? 'selected' : '' }}>Tech Startup</option>
                        <option value="Retail Store" {{ old('business_type') == 'Retail Store' ? 'selected' : '' }}>Retail Store</option>
                        <option value="Healthcare" {{ old('business_type') == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                        <option value="Fitness Club" {{ old('business_type') == 'Fitness Club' ? 'selected' : '' }}>Fitness Club</option>
                        <option value="Other" {{ old('business_type') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('business_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Description</label>
                    <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Describe what your business does..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    ✨ Generate Content
                </button>
            </form>
            
            <div class="mt-4 p-3 bg-light rounded-3 small text-muted">
                <strong>Limit:</strong> You can generate up to 5 websites per day.
            </div>
        </div>
    </div>

    <!-- Generation History -->
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <h4 class="fw-bold mb-4">Your AI Websites</h4>
            
            @if($websites->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Business</th>
                                <th>Type</th>
                                <th>Generated</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($websites as $site)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $site->business_name }}</div>
                                        <div class="small text-muted text-truncate" style="max-width: 200px;">{{ $site->website_title }}</div>
                                    </td>
                                    <td><span class="badge bg-info text-dark bg-opacity-10">{{ $site->business_type }}</span></td>
                                    <td class="small text-muted">{{ $site->created_at->diffForHumans() }}</td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#details-{{ $site->id }}">Details</button>
                                            <a href="{{ route('websites.preview', $site) }}" target="_blank" class="btn btn-sm btn-outline-primary">Preview</a>
                                            <a href="{{ route('websites.download', $site) }}" class="btn btn-sm btn-outline-secondary">Download</a>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="collapse" id="details-{{ $site->id }}">
                                    <td colspan="4" class="p-0">
                                        <div class="p-3 bg-light border-start border-4 border-info">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6 class="fw-bold small text-uppercase text-muted">Input (Prompt)</h6>
                                                    <ul class="list-unstyled mb-0 small">
                                                        <li><strong>Business:</strong> {{ $site->business_name }}</li>
                                                        <li><strong>Type:</strong> {{ $site->business_type }}</li>
                                                        <li><strong>Description:</strong> {{ $site->description }}</li>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6 border-start">
                                                    <h6 class="fw-bold small text-uppercase text-muted">Output (AI Response)</h6>
                                                    <ul class="list-unstyled mb-0 small">
                                                        <li><strong>Title:</strong> {{ $site->website_title }}</li>
                                                        <li><strong>Tagline:</strong> {{ $site->tagline }}</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $websites->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="fs-1 mb-3">🎨</div>
                    <h5 class="text-muted">No websites generated yet</h5>
                    <p class="text-muted small">Start by filling out the form on the left.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
