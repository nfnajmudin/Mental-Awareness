@extends('layouts.app')

@section('content')

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="d-flex justify-content-center mt-5">
        <div class="col-lg-6">
            <div class="card shadow border">
                <div class="card-body">
                    <form action="{{ route($userRole . '.' . $pageTitle . '.update', [$pageTitle => $$pageTitle->id]) }}" method="post">
                        @csrf
                        @method('PUT')
                        <span class="fs-3">{{ $pageTitle }} update</span>
                        <hr>
                        @if($pageTitle === 'answer')
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <label for="question_id" class="col-form-label">{{ __('Questions') }}</label>
                                <select name="question_id" id="question_id" class="form-select @error('question_id') is-invalid @enderror">
                                    @foreach($listOfQuestion as $question)
                                    <option value="{{ $question->id }}" {{ $$pageTitle && $$pageTitle->question_id === $question->id ? 'selected' : '' }}>{{ $question->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif
                        @if($pageTitle === 'question')
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <label for="category" class="form-label">Category:</label>
                                <select name="category" id="category" class="form-select" required>
                                    @foreach($categories as $value => $label)
                                        <option value="{{ $value }}" @selected(old('category', $$pageTitle->category) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <label for="name" class="form-label">{{ $pageTitle }} name:</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ $$pageTitle->name }}">
                            </div>
                        </div>
                        @if($pageTitle === 'answer')
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <label for="score" class="form-label">Score:</label>
                                <input type="number" min="0" max="3" name="score" id="score" class="form-control"
                                    value="{{ old('score', $$pageTitle->score) }}" required>
                            </div>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-lg-12 col-md-12">
                                <label for="remarks" class="form-label">Remarks:</label>
                                <input type="text" name="remarks" id="remarks" class="form-control" value="{{ $$pageTitle->remarks }}">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <input type="submit" value="Update" class="btn btn-primary">
                            </div>
                        </div>
                    </form>
                    <a href="{{ route($userRole . '.' . $pageTitle . '.index') }}">
                        <button class="btn btn-secondary mt-2">Back</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
