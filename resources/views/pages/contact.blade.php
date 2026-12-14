@extends('layouts.app')

@section('title', 'Contact | Intelligence & Security Studies — IUO')
@section('description', 'Contact the Department of Intelligence and Security Studies, Igbinedion University, Okada.')

@section('content')
<section
  class="interior-hero"
>
  <div
    class="site-container"
  >
    <div
      class="breadcrumb"
    >
      <a
        href="{{ route('home') }}"
        >Home</a
      ><span
        >/</span
      ><span
        >contact the department</span
      >
    </div>
    <span
      class="eyebrow"
      >CONTACT THE DEPARTMENT</span
    >
    <h1>
      Let’s start a conversation.
    </h1>
    <p>
      Connect with the department about the programme, admissions, or
      academic collaboration.
    </p>
    <div
      class="hero-rule"
    ></div>
  </div>
</section>
<section
  class="site-container content-section two-columns"
>
  <div>
    <span
      class="eyebrow"
      >GET IN TOUCH</span
    >
    <h2>
      We welcome your enquiry.
    </h2>
    <div
      class="contact-detail"
    >
      <svg
        aria-hidden="true"
        class="lucide lucide-map-pin"
        fill="none"
        height="24"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="24"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path
          d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"
        ></path>
        <circle cx="12" cy="10" r="3"></circle>
      </svg>
      <div
      >
        <h3
        >
          Visit the university
        </h3>
        <p
        >
          Department of Intelligence and Security Studies<br
          />College of Arts and Social Sciences<br
          />Igbinedion University, Okada<br
          />Edo State, Nigeria
        </p>
      </div>
    </div>
    <div
      class="contact-detail"
    >
      <svg
        aria-hidden="true"
        class="lucide lucide-mail"
        fill="none"
        height="24"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="24"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
        <rect height="16" rx="2" width="20" x="2" y="4"></rect>
      </svg>
      <div
      >
        <h3
        >
          Departmental email
        </h3>
        <p
        >
          Official address awaiting confirmation.
        </p>
      </div>
    </div>
    <div
      class="contact-detail"
    >
      <svg
        aria-hidden="true"
        class="lucide lucide-phone"
        fill="none"
        height="24"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="24"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path
          d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"
        ></path>
      </svg>
      <div
      >
        <h3
        >
          Departmental telephone
        </h3>
        <p
        >
          Official number awaiting confirmation.
        </p>
      </div>
    </div>
    <a
      class="text-link"
      href="https://iuokada.edu.ng/"
      rel="noreferrer"
      target="_blank"
      >University contact information
      <svg
        aria-hidden="true"
        class="lucide lucide-arrow-up-right"
        fill="none"
        height="15"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="15"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="M7 7h10v10"></path>
        <path d="M7 17 17 7"></path></svg></a
    ><iframe
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      src="https://maps.google.com/maps?q=Igbinedion%20University%20Okada&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
      title="Map of Igbinedion University, Okada"
    ></iframe>
  </div>
  <form
    action="{{ route('contact.store') }}"
    class="contact-form"
    id="enquiry"
    method="POST"
  >
    @csrf
    <h2>
      Send an enquiry
    </h2>
    @if (session('enquiry_sent'))
      <p class="form-notice" role="status">{{ session('enquiry_sent') }}</p>
    @endif
    @if ($errors->any())
      <div class="form-notice" role="alert">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <label
      >Full name<input
        autocomplete="name"
        maxlength="120"
        name="name"
        placeholder="Your full name"
        required=""
        value="{{ old('name') }}" /></label
    ><label
      >Email address<input
        autocomplete="email"
        name="email"
        placeholder="you@example.com"
        required=""
        type="email"
        value="{{ old('email') }}" /></label
    ><label
      >Enquiry topic<select
        name="topic"
      >
        @foreach (\App\Models\Enquiry::TOPICS as $topic)
          <option @selected(old('topic') === $topic)>{{ $topic }}</option>
        @endforeach
      </select></label
    ><label
      >Your message<textarea
        maxlength="5000"
        minlength="10"
        name="message"
        placeholder="How can we help?"
        required=""
        rows="5"
      >{{ old('message') }}</textarea></label
    ><button
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-4 py-2"
      type="submit"
    >
      Send enquiry
      <svg
        aria-hidden="true"
        class="lucide lucide-arrow-right"
        fill="none"
        height="24"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="24"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="M5 12h14"></path>
        <path d="m12 5 7 7-7 7"></path>
      </svg>
    </button>
  </form>
</section>
@endsection
