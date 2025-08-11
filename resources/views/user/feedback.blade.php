@extends('partials.user.main')
@section('content')
<section class="feedback-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-8">

                <div class="section-title text-center mb-4 mt-5">
                    <h2>We Value Your Feedback</h2>
                    <p>Help us improve by sharing your thoughts.</p>
                </div>

                <form id="feedbackForm" method="POST" action="#">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Your full name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold">Your Feedback</label>
                        <textarea class="form-control" id="message" name="message" rows="5" placeholder="Write your feedback here..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-4">Submit Feedback</button>
                </form>

            </div>
        </div>
    </div>
</section>