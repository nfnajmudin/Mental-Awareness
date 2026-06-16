@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($summary && $summary->results)
        <div class="mb-4">
            <h1 class="mb-2">Your Assessment Results</h1>
            <p class="text-muted">
                Scores are category subtotals multiplied by two. This assessment is not a diagnosis.
            </p>
        </div>

        <div class="row g-4">
            @foreach($summary->results as $result)
                <div class="col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h2 class="h4">{{ $result['category'] }}</h2>
                            <dl class="row mb-3">
                                <dt class="col-6">Score</dt>
                                <dd class="col-6">{{ $result['score'] }}</dd>
                                <dt class="col-6">Severity</dt>
                                <dd class="col-6"><strong>{{ $result['severity'] }}</strong></dd>
                            </dl>

                            <h3 class="h6">Recommendations</h3>
                            @forelse($result['recommendations'] as $recommendation)
                                <p class="mb-2" style="white-space: pre-line;">{{ $recommendation }}</p>
                            @empty
                                <p class="text-muted">No recommendation is configured for this result.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <form action="{{ route('assessment.reset') }}" method="POST" class="mt-4">
            @csrf
            <button class="btn btn-primary">Answer again</button>
        </form>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h1 class="mb-2">Mental Health Assessment</h1>
                <p class="text-muted mb-4">
                    Please read each statement and select a number 0, 1, 2, or 3 that indicates how much the statement applied to you over the past week.
                    <br>
                    Sila baca setiap kenyataan di bawah dan pilih jawapan 0, 1, 2, or 3 bagi menggambarkan keadaan anda sepanjang minggu yang lalu
                </p>

                <div class="d-flex flex-column gap-3">

                <div class="d-flex align-items-start">
                    <div class="score-circle">0</div>

                    <div class="ms-3">
                        <div class="fw-semibold">
                            Did not apply to me at all
                        </div>

                        <div class="text-muted fst-italic">
                            Tidak langsung menggambarkan keadaan saya
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-start">
                    <div class="score-circle">1</div>

                    <div class="ms-3">
                        <div class="fw-semibold">
                            Applied to me to some degree, or some of the time
                        </div>

                        <div class="text-muted fst-italic">
                            Sedikit atau jarang-jarang menggambarkan keadaan saya
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-start">
                    <div class="score-circle">2</div>

                    <div class="ms-3">
                        <div class="fw-semibold">
                            Applied to me to a considerable degree, good part of time
                        </div>

                        <div class="text-muted fst-italic">
                            Banyak atau kerap kali menggambarkan keadaan saya
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-start">
                    <div class="score-circle">3</div>

                    <div class="ms-3">
                        <div class="fw-semibold">
                            Applied to me very much, or most of the time
                        </div>

                        <div class="text-muted fst-italic">
                            Sangat banyak atau sangat kerap menggambarkan keadaan saya
                        </div>
                    </div>
                </div>

            </div>
        </div>
                <form action="{{ route($userRole.'.response.store') }}" method="POST">
                    @csrf
                    @forelse($listOfAnswer->groupBy('question_id') as $questionId => $answers)
                        <fieldset class="mb-4">
                            <legend class="h4">
                                {{ $answers->first()->question->name }}
                                <span class="badge bg-secondary fs-6">
                                    {{ ucfirst($answers->first()->question->category ?? 'Unassigned') }}
                                </span>
                            </legend>
                            <input type="hidden" name="responses[{{ $questionId }}][question_id]"
                                value="{{ $questionId }}">
                            <div class="row g-2">
                                @foreach($answers as $answer)
                                    <div class="col-lg-3 col-md-6">
                                        <input type="radio" class="btn-check"
                                            name="responses[{{ $questionId }}][answer_id]"
                                            id="answer_{{ $answer->id }}" value="{{ $answer->id }}"
                                            @checked(old("responses.{$questionId}.answer_id") == $answer->id)
                                            required>
                                        <label class="btn btn-outline-primary w-100 h-100"
                                            for="answer_{{ $answer->id }}">
                                            {{ $answer->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    @empty
                        <div class="alert alert-warning">
                            No assessment questions with answers are configured.
                        </div>
                    @endforelse

                    @if($listOfAnswer->isNotEmpty())
                        <button type="submit" class="btn btn-primary float-end">Submit assessment</button>
                    @endif
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
