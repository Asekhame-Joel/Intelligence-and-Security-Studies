@extends('layouts.app')

@section('title', 'About the Department | Intelligence & Security Studies — IUO')
@section('description', 'Discover the purpose, academic philosophy, and leadership of Intelligence and Security Studies at IUO.')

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
        >about the department</span
      >
    </div>
    <span
      class="eyebrow"
      >ABOUT THE DEPARTMENT</span
    >
    <h1>
      A department with purpose.
    </h1>
    <p>
      Bringing together analytical thinking, ethical leadership, and a
      deeper understanding of the challenges that shape our world.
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
      >OUR DEPARTMENT</span
    >
    <h2>
      Understanding complexity.<br
      />Inspiring responsible action.
    </h2>
    <p>
      Intelligence and Security Studies examines how information,
      policy, technology, and human behaviour influence security. Our
      departmental identity places critical enquiry and ethical practice
      at the centre of academic learning.
    </p>
    <p>
      Within the College of Arts and Social Sciences, the department
      brings an interdisciplinary perspective to the study of
      contemporary security challenges.
    </p>
  </div>
  <img
    alt="Illustrative academic study scene"
    class="content-photo"
    loading="lazy"
    src="{{ asset('images/security-students.jpg') }}"
  />
</section>
<section
  class="soft-section"
>
  <div
    class="site-container content-section"
  >
    <div
      class="section-heading"
    >
      <span
        class="eyebrow"
        >GUIDED BY PURPOSE</span
      >
      <h2>
        Our academic foundations
      </h2>
    </div>
    <div
      class="three-columns"
    >
      <article
        class="info-card"
      >
        <svg
          aria-hidden="true"
          class="lucide lucide-earth"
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
          <path d="M21.54 15H17a2 2 0 0 0-2 2v4.54"></path>
          <path
            d="M7 3.34V5a3 3 0 0 0 3 3a2 2 0 0 1 2 2c0 1.1.9 2 2 2a2 2 0 0 0 2-2c0-1.1.9-2 2-2h3.17"
          ></path>
          <path
            d="M11 21.95V18a2 2 0 0 0-2-2a2 2 0 0 1-2-2v-1a2 2 0 0 0-2-2H2.05"
          ></path>
          <circle cx="12" cy="12" r="10"></circle>
        </svg>
        <h3
        >
          Our vision
        </h3>
        <p
        >
          Official departmental vision statement awaiting confirmation.
        </p>
      </article>
      <article
        class="info-card"
      >
        <svg
          aria-hidden="true"
          class="lucide lucide-shield-check"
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
            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"
          ></path>
          <path d="m9 12 2 2 4-4"></path>
        </svg>
        <h3
        >
          Our mission
        </h3>
        <p
        >
          Official departmental mission statement awaiting confirmation.
        </p>
      </article>
      <article
        class="info-card"
      >
        <svg
          aria-hidden="true"
          class="lucide lucide-book-open"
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
          <path d="M12 7v14"></path>
          <path
            d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"
          ></path>
        </svg>
        <h3
        >
          Academic philosophy
        </h3>
        <p
        >
          Critical thinking, evidence-informed analysis, ethical
          judgement, and lifelong intellectual development.
        </p>
      </article>
    </div>
  </div>
</section>
<section
  class="site-container content-section two-columns"
>
  <div>
    <span
      class="eyebrow"
      >DEPARTMENTAL LEADERSHIP</span
    >
    <h2>
      A message from the Head of Department
    </h2>
    <p>
      The official welcome message and Head of Department’s details will
      be published once supplied by the university.
    </p>
  </div>
  <div
    class="lined-content"
  >
    <h3>
      Our commitment to excellence
    </h3>
    <p>
      Encouraging rigorous enquiry, responsible leadership,
      interdisciplinary learning, and thoughtful engagement with
      society.
    </p>
    <a
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background shadow-sm hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2"
      href="{{ route('faculty') }}"
      >Meet our department
      <svg
        aria-hidden="true"
        class="lucide lucide-arrow-up-right"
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
        <path d="M7 7h10v10"></path>
        <path d="M7 17 17 7"></path></svg
    ></a>
  </div>
</section>
<section
  class="admissions-band"
>
  <div
    class="site-container"
  >
    <div>
      <span
        class="eyebrow"
        >YOUR FUTURE STARTS HERE</span
      >
      <h2>
        Make a difference. Build a safer world.
      </h2>
      <p>
        Take the next step towards a future in intelligence and
        security.
      </p>
    </div>
    <a
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-4 py-2 gold-button"
      href="https://iuokada.waeup.org/applicants/ug2026/register"
      >Discover Admissions
      <svg
        aria-hidden="true"
        class="lucide lucide-arrow-up-right"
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
        <path d="M7 7h10v10"></path>
        <path d="M7 17 17 7"></path></svg
    ></a>
  </div>
</section>
@endsection
