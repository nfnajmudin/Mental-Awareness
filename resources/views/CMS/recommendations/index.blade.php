@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Recommendations</h1>
            <p class="text-muted mb-0">Recommendation text is selected by category and severity.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRecommendation">
            Create recommendation
        </button>
    </div>

    @include('CMS.partials.messages')

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Severity</th>
                            <th>Recommendation</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recommendations as $recommendation)
                            <tr>
                                <td>{{ $categories[$recommendation->category] ?? ucfirst($recommendation->category) }}</td>
                                <td>{{ $recommendation->severity }}</td>
                                <td style="white-space: pre-line;">{{ $recommendation->recommendation }}</td>
                                <td class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route($userRole.'.recommendation-template.edit', $recommendation) }}">Edit</a>
                                    <form method="POST"
                                        action="{{ route($userRole.'.recommendation-template.destroy', $recommendation) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this recommendation?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No recommendations configured.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createRecommendation" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route($userRole.'.recommendation-template.store') }}">
                @csrf
                <div class="modal-header">
                    <h2 class="modal-title fs-5">Create recommendation</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('CMS.recommendations.partials.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
