@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<style>
    /* Professional Styling for Contact Us Page */

    /* Ensure consistent base fonts and colors from your main layout.app */
    :root {
        --primary-color: #DC3545; /* A strong, appealing red for actions */
        --primary-hover-color: #C82333; /* Slightly darker on hover */
        --primary-rgb: 220, 53, 69; /* RGB for primary color, for rgba usage */
        --secondary-color: #343a40; /* Dark charcoal for main text/headings */
        --text-color: #495057; /* Medium grey for body text */
        --light-bg: #f8f9fa; /* Very light grey for subtle backgrounds */
        --border-light: #e9ecef; /* Light border color */
    }

    body {
        background-color: var(--light-bg);
        font-family: 'Inter', sans-serif, 'Montserrat';
        color: var(--text-color);
        line-height: 1.6;
    }

    .contact-header {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 3.8rem;
        color: var(--secondary-color);
        position: relative;
        padding-bottom: 25px;
        letter-spacing: -0.02em;
    }
    .contact-header::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 120px;
        height: 6px;
        background-color: var(--primary-color);
        border-radius: 4px;
    }

    .card {
        border-radius: 18px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-light);
        background-color: #fff;
        overflow: hidden;
        animation: fadeInSlideUp 0.8s ease-out forwards; /* Animation for the card */
    }
    @keyframes fadeInSlideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    h4 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 1.8rem;
        position: relative;
        padding-bottom: 10px;
        font-size: 1.7rem;
    }
    h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 4px;
        background-color: var(--primary-color);
        border-radius: 2px;
    }
    h5 { /* For "Our Location", "Business Hours" */
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }


    .form-label {
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: .6rem;
        font-size: 0.95rem;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid var(--border-light);
        padding: 14px 18px;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(var(--primary-rgb), 0.15);
        background-color: #fff;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        font-weight: 600;
        padding: 15px 30px;
        font-size: 1.25rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(var(--primary-rgb), 0.25);
    }
    .btn-primary:hover {
        background-color: var(--primary-hover-color);
        border-color: var(--primary-hover-color);
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(var(--primary-rgb), 0.35);
    }
    .btn-primary i {
        margin-left: 8px; /* Space between text and icon */
    }

    /* Information section (right card) */
    .info-icon {
        color: var(--primary-color);
        font-size: 1.5rem; /* Larger icons for contact info */
        width: 30px; /* Fixed width for alignment */
        text-align: center;
    }
    .contact-info p {
        display: flex;
        align-items: center;
        margin-bottom: 1rem; /* Spacing between info lines */
        font-size: 1.1rem;
        color: var(--text-color);
    }
    .contact-info p span {
        margin-left: 10px; /* Space between icon and text */
    }

    .business-hours p {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        color: var(--text-color);
    }

    .map-container {
        border-radius: 10px;
        overflow: hidden; /* Ensures map adheres to border-radius */
        border: 1px solid var(--border-light);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05); /* Subtle shadow for the map */
    }
    .map-container iframe {
        border:0;
        width: 100%;
        height: 350px; /* Adjusted map height for better visibility */
        display: block; /* Remove extra space below iframe */
    }

    /* --- New Styles for Displaying Contacts --- */
    .saved-contacts-section {
        margin-top: 60px; /* Space above this section */
    }

    .saved-contacts-header {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 2.5rem;
        color: var(--secondary-color);
        position: relative;
        padding-bottom: 20px;
        letter-spacing: -0.01em;
        text-align: center;
    }
    .saved-contacts-header::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 80px;
        height: 5px;
        background-color: var(--primary-color);
        border-radius: 3px;
    }

    .contact-message-card {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        border: 1px solid var(--border-light);
        background-color: white;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-bottom: 20px; /* Space between cards */
    }
    .contact-message-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.08);
    }
    .contact-message-card .card-body {
        padding: 25px;
    }
    .contact-message-card .message-meta {
        font-size: 0.9rem;
        color: #6c757d;
    }
    .contact-message-card .message-content {
        white-space: pre-wrap; /* Preserve whitespace and line breaks */
        font-size: 1rem;
        color: var(--text-color);
    }
    .no-contacts-message {
        padding: 40px;
        border-radius: 15px;
        background-color: #fff;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        text-align: center;
        color: #6c757d;
    }

</style>

<div class="container py-5">
    <h1 class="text-center mb-5 contact-header animate__animated animate__fadeInDown">Contact Us</h1>
    <div class="row justify-content-center g-4">
        <div class="col-lg-6">
            <div class="card p-4 animate__animated animate__fadeInLeft">
                <h4 class="mb-4">Send us a Message</h4>
                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="contactName" class="form-label">Your Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="contactName" name="name" value="{{ old('name') }}" required placeholder="Enter your full name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="contactEmail" class="form-label">Your Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="contactEmail" name="email" value="{{ old('email') }}" required placeholder="name@example.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="contactSubject" class="form-label">Subject</label>
                        <input type="text" class="form-control @error('subject') is-invalid @enderror" id="contactSubject" name="subject" value="{{ old('subject') }}" placeholder="Regarding my order...">
                        @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="contactMessage" class="form-label">Message</label>
                        <textarea class="form-control @error('message') is-invalid @enderror" id="contactMessage" name="message" rows="6" required placeholder="Type your message here...">{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Send Message <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card p-4 animate__animated animate__fadeInRight">
                <h4 class="mb-4">Find Us</h4>
                <div class="contact-info mb-4">
                    <p><i class="fas fa-map-marker-alt info-icon"></i> <span>123 Food Street, Culinary City, FC 56789</span></p>
                    <p><i class="fas fa-phone-alt info-icon"></i> <span>+1 (555) 123-4567</span></p>
                    <p><i class="fas fa-envelope info-icon"></i> <span>info@foodiedelight.com</span></p>
                </div>
                <hr class="my-4">
                <h5 class="mb-3">Business Hours</h5>
                <div class="business-hours mb-4">
                    <p><strong>Monday - Friday:</strong> 9:00 AM - 10:00 PM</p>
                    <p><strong>Saturday - Sunday:</strong> 10:00 AM - 11:00 PM</p>
                </div>

                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3401.769974271887!2d73.4542713!3d31.5032591!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39185a0c02c6386d%3A0x6b4f7e2c9f9a2e6e!2sOkara%2C%20Punjab%2C%20Pakistan!5e0!3m2!1sen!2sus!4v1719363065050!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>

    ---

    {{-- Section to Display Saved Contacts --}}
    <div class="saved-contacts-section">
        <h2 class="saved-contacts-header animate__animated animate__fadeInUp">All Messages Received</h2>

        @if($contacts->isEmpty())
            <div class="no-contacts-message animate__animated animate__fadeIn">
                <i class="fas fa-inbox fa-4x mb-3 text-muted"></i>
                <p class="lead">No contact messages received yet.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($contacts as $contact)
                    <div class="col-md-6 col-lg-4 animate__animated animate__fadeInUp">
                        <div class="card contact-message-card h-100">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary">{{ $contact->subject ?? 'No Subject' }}</h5>
                                <p class="message-meta">
                                    <strong>From:</strong> {{ $contact->name }} ({{ $contact->email }})<br>
                                    <small>Received: {{ $contact->created_at->format('M d, Y H:i A') }}</small>
                                </p>
                                <p class="card-text message-content mt-3 flex-grow-1">{{ $contact->message }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
