@extends('layouts.app')

@section('title', 'Student Experience | Intelligence & Security Studies — IUO')
@section('description', 'Explore academic life, student development, mentorship, and career preparation at Igbinedion University.')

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
        >student experience</span
      >
    </div>
    <span
      class="eyebrow"
      >STUDENT EXPERIENCE</span
    >
    <h1>
      Grow beyond the classroom.
    </h1>
    <p>
      A university journey built around curiosity, connection, personal
      development, and a sense of purpose.
    </p>
    <div
      class="hero-rule"
    ></div>
  </div>
</section>
<section
  class="site-container content-section two-columns"
>
  <img
    alt="Illustrative scene of students collaborating on academic work"
    class="content-photo"
    loading="lazy"
    src="{{ asset('images/security-students.jpg') }}"
  />
  <div>
    <span
      class="eyebrow"
      >LIFE AT UNIVERSITY</span
    >
    <h2>
      A place to discover<br
      />what you can become.
    </h2>
    <p>
      University life is an opportunity to build confidence, connect
      with different perspectives, and develop the habits of a
      thoughtful professional.
    </p>
    <p>
      Explore the university’s official resources for current campus
      facilities, student services, and activities.
    </p>
    <a
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background shadow-sm hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2"
      href="https://iuokada.edu.ng/"
      rel="noreferrer"
      target="_blank"
      >Explore Igbinedion University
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
  class="soft-section"
>
  <div
    class="site-container content-section"
  >
    <span
      class="eyebrow"
      >BEYOND THE CLASSROOM</span
    >
    <h2>
      Curiosity. Connection. Growth.
    </h2>
    <div
      class="three-columns"
    >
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
          Academic mentorship
        </h3>
        <p
        >
          Build academic confidence through meaningful dialogue and
          thoughtful guidance.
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
          Seminars &amp; workshops
        </h3>
        <p
        >
          Engage with contemporary questions and develop new
          perspectives.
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
          Career preparation
        </h3>
        <p
        >
          Reflect on professional pathways, transferable skills, and
          ethical responsibility.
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
          Practical learning
        </h3>
        <p
        >
          Connect academic ideas with real-world security questions.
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
          Research opportunities
        </h3>
        <p
        >
          Develop the curiosity and discipline needed for independent
          enquiry.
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
          Student development
        </h3>
        <p
        >
          Strengthen communication, collaboration, and analytical
          thinking.
        </p>
      </article>
    </div>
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
