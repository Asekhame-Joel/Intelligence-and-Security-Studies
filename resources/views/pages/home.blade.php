@extends('layouts.app')

@section('title', 'Department of Intelligence & Security Studies | Intelligence & Security Studies — IUO')
@section('description', 'Developing strategic minds for a safer and more secure world at Igbinedion University, Okada. Explore our B.Sc. programme, research, and admissions.')

@section('content')
<section class="home-hero">
  <img
    alt="Illustrative scene of university students analysing information together"
    class="hero-photo"
    height="1024"
    src="{{ asset('images/security-students.jpg') }}"
    width="1920"
  />
  <div
    class="hero-overlay"
  ></div>
  <div
    class="site-container hero-content"
  >
    <span
      class="hero-eyebrow"
      ><span></span>
      KNOWLEDGE WITH PURPOSE. SECURITY WITH INTEGRITY.</span
    >
    <h1>
      Department of<br
      />Intelligence &amp;<br
      /><span
        >Security Studies</span
      >
    </h1>
    <p
      class="hero-college"
    >
      College of Arts and Social Sciences<br
      />Igbinedion University, Okada
    </p>
    <div
      class="hero-tagline"
    >
      Developing strategic minds for a safer<br
        class="desktop-break"
      />
      and more secure world.
    </div>
    <div
      class="hero-buttons"
    >
      <a
        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground shadow hover:bg-primary/90 h-9 px-4 py-2 gold-button"
        href="{{ route('academics') }}"
        >Explore Our Programme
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
          <path d="m12 5 7 7-7 7"></path></svg></a
      ><a
        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background shadow-sm hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2 hero-outline"
        href="https://iuokada.waeup.org/applicants/ug2026/register"
        >Apply for Admission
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
  </div>
  <div
    class="hero-caption"
  >
    ANALYTICAL THINKING. REAL-WORLD PURPOSE.
  </div>
</section>
<section
  class="quick-links"
>
  <div
    class="site-container"
  >
    <a
      href="{{ route('academics') }}"
      ><svg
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
        <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path></svg
      ><span
        ><strong
          >Our Programme</strong
        ><small
          >B.Sc. Intelligence &amp; Security Studies</small
        ></span
      ><svg
        aria-hidden="true"
        class="lucide lucide-arrow-up-right"
        fill="none"
        height="18"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="18"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="M7 7h10v10"></path>
        <path d="M7 17 17 7"></path></svg></a
    ><a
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
        <circle cx="20" cy="8" r=".5"></circle></svg
      ><span
        ><strong
          >Research &amp; Innovation</strong
        ><small
          >Ideas that shape a safer tomorrow</small
        ></span
      ><svg
        aria-hidden="true"
        class="lucide lucide-arrow-up-right"
        fill="none"
        height="18"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="18"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="M7 7h10v10"></path>
        <path d="M7 17 17 7"></path></svg></a
    ><a
      href="{{ route('student-experience') }}"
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
        <circle cx="12" cy="12" r="10"></circle></svg
      ><span
        ><strong
          >Student Experience</strong
        ><small
          >Discover life beyond the classroom</small
        ></span
      ><svg
        aria-hidden="true"
        class="lucide lucide-arrow-up-right"
        fill="none"
        height="18"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="18"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="M7 7h10v10"></path>
        <path d="M7 17 17 7"></path></svg
    ></a>
  </div>
</section>
<section
  class="site-container welcome-section"
>
  <div
    class="welcome-image"
  >
    <img
      alt="Entrance to Igbinedion University, Okada"
      loading="lazy"
      src="{{ asset('images/iuo-campus.jpg') }}"
    />
    <div
      class="image-note"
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
        <path d="m9 12 2 2 4-4"></path></svg
      ><span
        >Ethical leadership.<br
        /><strong
          >Meaningful impact.</strong
        ></span
      >
    </div>
  </div>
  <div
    class="welcome-content"
  >
    <span class="eyebrow"
      >WELCOME TO THE DEPARTMENT</span
    >
    <h2>
      Understanding today.<br
      />Securing tomorrow.
    </h2>
    <p class="lead-text">
      The world is changing. We prepare minds to understand it — and
      help protect it.
    </p>
    <p>
      At the Department of Intelligence and Security Studies, we explore
      the intersection of intelligence, technology, policy, and human
      security. Our approach brings rigorous analytical thinking
      together with a commitment to ethical and responsible leadership.
    </p>
    <p>
      Discover an academic journey shaped by curiosity, critical
      enquiry, and a clear sense of purpose.
    </p>
    <a
      class="text-link"
      href="{{ route('about') }}"
      >Discover our department
      <svg
        aria-hidden="true"
        class="lucide lucide-arrow-right"
        fill="none"
        height="16"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="16"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="M5 12h14"></path>
        <path d="m12 5 7 7-7 7"></path></svg
    ></a>
  </div>
</section>
<section
  class="focus-section"
>
  <div
    class="site-container"
  >
    <div
      class="section-heading-row"
    >
      <div>
        <span
          class="eyebrow"
          >OUR ACADEMIC FOCUS</span
        >
        <h2>
          Different perspectives.<br
          />One shared purpose.
        </h2>
      </div>
      <p>
        Explore the disciplines that help us understand complex
        challenges and build a more secure world.
      </p>
    </div>
    <div
      class="home-focus-grid"
    >
      <a
        class="academic-card"
        href="{{ route('academics') }}"
        ><span
          class="academic-number"
          >01</span
        ><svg
          aria-hidden="true"
          class="lucide lucide-brain-circuit academic-icon"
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
        <h3>
          Intelligence &amp; Strategic Analysis
        </h3>
        <p>
          Turn information into insight. Explore analytical thinking,
          intelligence processes, and strategic decision-making.
        </p>
        <span
          class="academic-link"
          >Explore area
          <svg
            aria-hidden="true"
            class="lucide lucide-arrow-up-right"
            fill="none"
            height="16"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewbox="0 0 24 24"
            width="16"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M7 7h10v10"></path>
            <path d="M7 17 17 7"></path></svg></span></a
      ><a
        class="academic-card"
        href="{{ route('academics') }}"
        ><span
          class="academic-number"
          >02</span
        ><svg
          aria-hidden="true"
          class="lucide lucide-shield-check academic-icon"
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
        <h3>
          National &amp; International Security
        </h3>
        <p>
          Understand evolving security challenges, institutions, and the
          dynamics of a connected world.
        </p>
        <span
          class="academic-link"
          >Explore area
          <svg
            aria-hidden="true"
            class="lucide lucide-arrow-up-right"
            fill="none"
            height="16"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewbox="0 0 24 24"
            width="16"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M7 7h10v10"></path>
            <path d="M7 17 17 7"></path></svg></span></a
      ><a
        class="academic-card"
        href="{{ route('academics') }}"
        ><span
          class="academic-number"
          >03</span
        ><svg
          aria-hidden="true"
          class="lucide lucide-monitor-check academic-icon"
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
        <h3>
          Cybersecurity &amp; Digital Intelligence
        </h3>
        <p>
          Examine digital threats, emerging technologies, and the
          changing landscape of information security.
        </p>
        <span
          class="academic-link"
          >Explore area
          <svg
            aria-hidden="true"
            class="lucide lucide-arrow-up-right"
            fill="none"
            height="16"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewbox="0 0 24 24"
            width="16"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M7 7h10v10"></path>
            <path d="M7 17 17 7"></path></svg></span></a
      ><a
        class="academic-card"
        href="{{ route('academics') }}"
        ><span
          class="academic-number"
          >04</span
        ><svg
          aria-hidden="true"
          class="lucide lucide-scale academic-icon"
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
        <h3>
          Security Policy &amp; Risk Management
        </h3>
        <p>
          Connect ethical judgement with policy analysis, risk
          assessment, and responsible leadership.
        </p>
        <span
          class="academic-link"
          >Explore area
          <svg
            aria-hidden="true"
            class="lucide lucide-arrow-up-right"
            fill="none"
            height="16"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            viewbox="0 0 24 24"
            width="16"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path d="M7 7h10v10"></path>
            <path d="M7 17 17 7"></path></svg></span
      ></a>
    </div>
  </div>
</section>
<section
  class="site-container purpose-section"
>
  <div>
    <span class="eyebrow"
      >WHY INTELLIGENCE &amp; SECURITY STUDIES?</span
    >
    <h2>
      A future defined<br
      />by your impact.
    </h2>
    <p>
      Develop a perspective that goes beyond the obvious. Learn to
      question, analyse, and approach security challenges with
      confidence and integrity.
    </p>
    <a
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background shadow-sm hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2"
      href="{{ route('academics') }}"
      >Explore the B.Sc. programme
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
    class="purpose-list"
  >
    <div>
      <svg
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
        <circle cx="20" cy="8" r=".5"></circle></svg
      ><span
        ><h3>
          Think critically
        </h3>
        <p>
          Build analytical skills and make evidence-informed judgements.
        </p></span
      >
    </div>
    <div>
      <svg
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
        <path d="M7 21h10"></path></svg
      ><span
        ><h3>
          Lead with integrity
        </h3>
        <p>
          Put ethical responsibility at the heart of security practice.
        </p></span
      >
    </div>
    <div>
      <svg
        aria-hidden="true"
        class="lucide lucide-briefcase-business"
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
        <path d="M12 12h.01"></path>
        <path d="M16 6V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
        <path d="M22 13a18.15 18.15 0 0 1-20 0"></path>
        <rect height="14" rx="2" width="20" x="2" y="6"></rect></svg
      ><span
        ><h3>
          Explore meaningful careers
        </h3>
        <p>
          Consider pathways in intelligence, policy, risk management,
          cybersecurity, and research.
        </p></span
      >
    </div>
  </div>
</section>
<section
  class="research-strip"
>
  <div
    class="site-container"
  >
    <div>
      <span
        class="eyebrow"
        >RESEARCH &amp; INNOVATION</span
      >
      <h2>
        Asking better questions.<br
        />Opening new possibilities.
      </h2>
      <p>
        From strategic intelligence to digital security, explore the
        ideas shaping our collective future.
      </p>
      <a
        class="text-link"
        href="{{ route('research') }}"
        >Explore our research themes
        <svg
          aria-hidden="true"
          class="lucide lucide-arrow-right"
          fill="none"
          height="16"
          stroke="currentColor"
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          viewbox="0 0 24 24"
          width="16"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path d="M5 12h14"></path>
          <path d="m12 5 7 7-7 7"></path></svg
      ></a>
    </div>
    <div
      class="research-symbol"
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
        <circle cx="12" cy="12" r="10"></circle></svg
      ><span
        >INSIGHT → INNOVATION → IMPACT</span
      >
    </div>
  </div>
</section>
<section
  class="site-container home-news"
>
  <div
    class="section-heading-row"
  >
    <div>
      <span
        class="eyebrow"
        >STAY CONNECTED</span
      >
      <h2>
        News &amp; announcements
      </h2>
    </div>
    <a
      class="text-link"
      href="{{ route('news') }}"
      >All news &amp; events
      <svg
        aria-hidden="true"
        class="lucide lucide-arrow-right"
        fill="none"
        height="16"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewbox="0 0 24 24"
        width="16"
        xmlns="http://www.w3.org/2000/svg"
      >
        <path d="M5 12h14"></path>
        <path d="m12 5 7 7-7 7"></path></svg
    ></a>
  </div>
  <div
    class="news-teaser"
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
    <div>
      <h3>
        From our academic community
      </h3>
      <p>
        Departmental announcements and upcoming events will be published
        as they are confirmed.
      </p>
    </div>
    <a
      class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background shadow-sm hover:bg-accent hover:text-accent-foreground h-9 px-4 py-2"
      href="https://iuokada.edu.ng/"
      rel="noreferrer"
      target="_blank"
      >University news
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
