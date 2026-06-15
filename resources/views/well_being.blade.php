@extends('layouts.page')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border shadow">
                <div class="card-body">
                    <!-- Video Section -->
                    <div class="row mb-4">
                        <center>
                            <div class="col-lg-12">
                                @include('component/page/video')
                            </div>
                        </center>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-mg-12 mt-3">
            <div class="card border shadow">
                <div class="card-body">
                    <!-- Image Section -->
                    <div class="row mb-4">
                        <div class="col-lg-6 col-md-6 col-sm-12 d-flex justify-content-center align-items-center">
                            <img src="{{ asset('image/wmhd.webp') }}" alt="WorldMenatalHealthDay" class="img-fluid rounded">
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 d-flex justify-content-center align-items-center">
                            <img src="{{ asset('image/wmhd2.jpg') }}" alt="TipstoImproveMental" class="img-fluid rounded">
                        </div>
                    </div>

                    <!-- Text Content -->
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                            <h2 class="mb-3">World Mental Health Day</h2>
                            <p class="lead">Today, we join hands to observe World Mental Health Day with this year’s theme:</p>
                            <h3 class="text-primary font-weight-bold mb-4">"It is Time to Prioritize Mental Health in the University."</h3>

                            <p>
                            The Universiti Sultan Zainal Abidin (UniSZA) community is deeply committed to raising awareness and promoting mental well-being among its students. Through UniSZA's Mental Health and Psychosocial Support Services, professional counselors, doctors, and psychologists are available to provide compassionate care and guidance.
                            </p>

                            <p>
                                <strong>We’re here to listen and support you 24/7, Monday through Sunday.</strong>
                            </p>

                            <h5 class="mt-4">Reach Out to Us:</h5>
                            <ul class="list-unstyled mb-4">
                                <li>• <strong>012-9876543(ezzudin)</strong> (6:00 a.m. to 6:00 p.m.)</li>
                                <li>• <strong>012-3456789(farhan)</strong> (6:00 p.m. to 6:00 a.m.)</li>
                            </ul>

                            <h5 class="mt-4">Mental Health Crisis Support in Malaysia</h5>
                            <p>Available 24/7 for mental health assistance:</p>
                            <ul class="list-unstyled mb-4">
                                <li>• <strong>Dial 15555</strong> (Talian HEAL)</li>
                                <li>• <strong>03-7627 2929 (Calls)</strong> (Befrienders Kuala Lumpur)</li>
                                <li>• <strong>03-2935 9935</strong> (Mental Health Psychosocial Support Services by Ministry of Health Malaysia)</li>
                                <li>• <strong>014-322 3392 (WhatsApp support)</strong> (Mental Health Psychosocial Support Services by Ministry of Health Malaysia)</li>
                                <li>• <strong>0966-351-4518</strong> (Globe/TM)</li>
                            </ul>

                            <p class="font-italic mt-4">Remember, you are not alone. We are here for you.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
