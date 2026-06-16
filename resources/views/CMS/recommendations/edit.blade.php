@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">
        <div class="card-body">
            <h1 class="h3">Edit Recommendation</h1>
            @include('CMS.partials.messages')
            <form method="POST" action="{{ route($userRole.'.recommendation-template.update', $recommendation) }}">
                @csrf
                @method('PUT')
                @include('CMS.recommendations.partials.form')
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary">Update</button>
                    <a class="btn btn-secondary" href="{{ route($userRole.'.recommendation-template.index') }}">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
