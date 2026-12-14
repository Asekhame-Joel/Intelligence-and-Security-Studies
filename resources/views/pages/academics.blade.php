@extends('layouts.app')

@section('title', 'B.Sc. Programme | Intelligence & Security Studies — IUO')
@section('description', 'Explore the B.Sc. Intelligence and Security Studies programme, academic focus areas, and curriculum updates.')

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
        >academics</span
      >
    </div>
    <span
      class="eyebrow"
      >ACADEMICS</span
    >
    <h1>
      Knowledge that makes a difference.
    </h1>
    <p>
      B.Sc. Intelligence and Security Studies — an academic foundation
      for understanding intelligence, security, and strategic
      decision-making.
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
      >THE UNDERGRADUATE PROGRAMME</span
    >
    <h2>
      B.Sc. Intelligence &amp;<br
      />Security Studies
    </h2>
    <p>
      Develop a thoughtful understanding of intelligence and security
      through the perspectives of policy, technology, research, and
      human behaviour.
    </p>
    <a
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-4 py-2"
      href="https://iuokada.waeup.org/applicants/ug2026/register"
      >Explore admissions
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
  <div
    class="programme-summary"
  >
    <svg
      aria-hidden="true"
      class="lucide lucide-graduation-cap"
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
        d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"
      ></path>
      <path d="M22 10v6"></path>
      <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
    </svg>
    <div>
      <small
        >QUALIFICATION</small
      >
      <h3>
        Bachelor of Science
      </h3>
    </div>
    <div>
      <small
        >DEPARTMENT</small
      >
      <p>
        Intelligence and Security Studies
      </p>
    </div>
    <div>
      <small
        >COLLEGE</small
      >
      <p>
        Natural and Applied Sciences
      </p>
    </div>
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
      >AREAS OF STUDY</span
    >
    <h2>
      A broad perspective on security
    </h2>
    <div
      class="three-columns focus-grid"
    >
      <a
        class="info-card focus-card"
        href="{{ route('research') }}"
        ><svg
          aria-hidden="true"
          class="lucide lucide-brain-circuit"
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
            d="M12 5a3 3 0 1 0-5.997.125 4 4 0 0 0-2.526 5.77 4 4 0 0 0 .556 6.588A4 4 0 1 0 12 18Z"
          ></path>
          <path d="M9 13a4.5 4.5 0 0 0 3-4"></path>
          <path d="M6.003 5.125A3 3 0 0 0 6.401 6.5"></path>
          <path d="M3.477 10.896a4 4 0 0 1 .585-.396"></path>
          <path d="M6 18a4 4 0 0 1-1.967-.516"></path>
          <path d="M12 13h4"></path>
          <path d="M12 18h6a2 2 0 0 1 2 2v1"></path>
          <path d="M12 8h8"></path>
          <path d="M16 8V5a2 2 0 0 1 2-2"></path>
          <circle cx="16" cy="13" r=".5"></circle>
          <circle cx="18" cy="3" r=".5"></circle>
          <circle cx="20" cy="21" r=".5"></circle>
          <circle cx="20" cy="8" r=".5"></circle>
        </svg>
        <h3
        >
          Intelligence &amp; Strategic Analysis
        </h3>
        <p
        >
          Turn information into insight. Explore analytical thinking,
          intelligence processes, and strategic decision-making.
        </p>
        <svg
          aria-hidden="true"
          class="lucide lucide-arrow-up-right card-arrow"
          fill="none"
          height="17"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="17"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M7 7h10v10"></path>
          <path d="M7 17 17 7"></path></svg></a
      ><a
        class="info-card focus-card"
        href="{{ route('research') }}"
        ><svg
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
          National &amp; International Security
        </h3>
        <p
        >
          Understand evolving security challenges, institutions, and the
          dynamics of a connected world.
        </p>
        <svg
          aria-hidden="true"
          class="lucide lucide-arrow-up-right card-arrow"
          fill="none"
          height="17"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="17"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M7 7h10v10"></path>
          <path d="M7 17 17 7"></path></svg></a
      ><a
        class="info-card focus-card"
        href="{{ route('research') }}"
        ><svg
          aria-hidden="true"
          class="lucide lucide-monitor-check"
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
          <path d="m9 10 2 2 4-4"></path>
          <rect height="14" rx="2" width="20" x="2" y="3"></rect>
          <path d="M12 17v4"></path>
          <path d="M8 21h8"></path>
        </svg>
        <h3
        >
          Cybersecurity &amp; Digital Intelligence
        </h3>
        <p
        >
          Examine digital threats, emerging technologies, and the
          changing landscape of information security.
        </p>
        <svg
          aria-hidden="true"
          class="lucide lucide-arrow-up-right card-arrow"
          fill="none"
          height="17"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="17"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M7 7h10v10"></path>
          <path d="M7 17 17 7"></path></svg></a
      ><a
        class="info-card focus-card"
        href="{{ route('research') }}"
        ><svg
          aria-hidden="true"
          class="lucide lucide-scale"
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
          <path d="M12 3v18"></path>
          <path d="m19 8 3 8a5 5 0 0 1-6 0zV7"></path>
          <path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1"></path>
          <path d="m5 8 3 8a5 5 0 0 1-6 0zV7"></path>
          <path d="M7 21h10"></path>
        </svg>
        <h3
        >
          Security Policy &amp; Risk Management
        </h3>
        <p
        >
          Connect ethical judgement with policy analysis, risk
          assessment, and responsible leadership.
        </p>
        <svg
          aria-hidden="true"
          class="lucide lucide-arrow-up-right card-arrow"
          fill="none"
          height="17"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="17"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M7 7h10v10"></path>
          <path d="M7 17 17 7"></path></svg></a
      ><a
        class="info-card focus-card"
        href="{{ route('research') }}"
        ><svg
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
          Peace &amp; Conflict Studies
        </h3>
        <p
        >
          Explore conflict prevention, peacebuilding, and approaches to
          sustainable human security.
        </p>
        <svg
          aria-hidden="true"
          class="lucide lucide-arrow-up-right card-arrow"
          fill="none"
          height="17"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="17"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M7 7h10v10"></path>
          <path d="M7 17 17 7"></path></svg></a
      ><a
        class="info-card focus-card"
        href="{{ route('research') }}"
        ><svg
          aria-hidden="true"
          class="lucide lucide-fingerprint-pattern"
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
          <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"></path>
          <path d="M14 13.12c0 2.38 0 6.38-1 8.88"></path>
          <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"></path>
          <path d="M2 12a10 10 0 0 1 18-6"></path>
          <path d="M2 16h.01"></path>
          <path d="M21.8 16c.2-2 .131-5.354 0-6"></path>
          <path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"></path>
          <path d="M8.65 22c.21-.66.45-1.32.57-2"></path>
          <path d="M9 6.8a6 6 0 0 1 9 5.2v2"></path>
        </svg>
        <h3
        >
          Emerging Security Technologies
        </h3>
        <p
        >
          Consider how innovation is shaping intelligence practice and
          the future of security.
        </p>
        <svg
          aria-hidden="true"
          class="lucide lucide-arrow-up-right card-arrow"
          fill="none"
          height="17"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="17"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M7 7h10v10"></path>
          <path d="M7 17 17 7"></path></svg
      ></a>
    </div>
  </div>
</section>
<section
  class="site-container content-section two-columns"
>
  <div>
    <span
      class="eyebrow"
      >ACADEMIC STRUCTURE</span
    >
    <h2>
      Your learning journey
    </h2>
    <p>
      Approved course titles, credit units, and progression requirements
      will be added following official confirmation.
    </p>
    <div
      class="faq-list"
    >
      <details
      >
        <summary
        >
          100 Level — Foundation<span
            >+</span
          >
        </summary>
        <p
        >
          Approved curriculum awaiting publication by the department.
        </p>
      </details>
      <details
      >
        <summary
        >
          200 Level — Developing understanding<span
            >+</span
          >
        </summary>
        <p
        >
          Approved curriculum awaiting publication by the department.
        </p>
      </details>
      <details
      >
        <summary
        >
          300 Level — Deepening perspectives<span
            >+</span
          >
        </summary>
        <p
        >
          Approved curriculum awaiting publication by the department.
        </p>
      </details>
      <details
      >
        <summary
        >
          400 Level — Advanced study<span
            >+</span
          >
        </summary>
        <p
        >
          Approved curriculum awaiting publication by the department.
        </p>
      </details>
    </div>
  </div>
  <div>
    <span
      class="eyebrow"
      >PROGRAMME QUESTIONS</span
    >
    <h2>
      Good questions.<br
      />Clear answers.
    </h2>
    <div
      class="faq-list"
    >
      <details
      >
        <summary
        >
          What qualification does the programme lead to?<span
            >+</span
          >
        </summary>
        <p>
          The programme leads to a Bachelor of Science (B.Sc.) in
          Intelligence and Security Studies.
        </p>
      </details>
      <details
      >
        <summary
        >
          Where can I find the approved curriculum?<span
            >+</span
          >
        </summary>
        <p>
          The approved curriculum and course details will be published
          following departmental confirmation. No unofficial course
          titles or credit units are listed here.
        </p>
      </details>
      <details
      >
        <summary
        >
          How do I apply?<span
            >+</span
          >
        </summary>
        <p>
          Visit the official Igbinedion University application portal.
          Confirm programme availability and current application
          instructions directly with the university.
        </p>
      </details>
      <details
      >
        <summary
        >
          What career areas can this field support?<span
            >+</span
          >
        </summary>
        <p>
          Relevant fields include intelligence analysis, security
          policy, cybersecurity, risk management, research, and
          peacebuilding. Individual opportunities depend on further
          experience and employer requirements.
        </p>
      </details>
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
