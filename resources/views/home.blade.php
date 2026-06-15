@extends('layouts.app')
@section('title', 'Wedo Inc. — Outsource with Confidence')

@section('content')

{{-- ══ HERO ══ --}}
<section class="hero" id="hero">

    {{-- Big watermark logo: absolutely positioned BEHIND text --}}
    <img src="{{ asset('images/WEDOLOGO.png') }}"
         alt=""
         class="hero__watermark"
         aria-hidden="true">

    {{-- Main hero content --}}
    <div class="hero__content">
        <div class="container">
            <div class="hero__copy">
                <div class="hero__eyebrow">Philippines #1 BPO Partner</div>
                <h1 class="hero__title">
                    Do what<br>
                    you do <span class="accent">best.</span><br>
                    Outsource<br>
                    the rest.
                </h1>
                <p class="hero__subtitle">
                    Wedo Inc. delivers world-class business process outsourcing —
                    customer support, finance, IT, and HR — so you can focus on
                    growing your core business.
                </p>
                <div class="hero__actions">
                    <a href="#contact" class="btn-primary">
                        Get a free consultation
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="#services" class="btn-ghost">
                        Explore services →
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats bar — fully separate from copy, no overlap --}}
    <div class="hero__stats">
        <div class="container">
            <div class="hero__stats-inner">
                <div class="hero__stat">
                    <div class="hero__stat-num">200<span>+</span></div>
                    <div class="hero__stat-label">Global clients</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-num">98<span>%</span></div>
                    <div class="hero__stat-label">Client retention</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-num">15<span>+</span></div>
                    <div class="hero__stat-label">Years experience</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-num">24<span>/7</span></div>
                    <div class="hero__stat-label">Always available</div>
                </div>
            </div>
        </div>
    </div>

</section>

{{-- ══ TRUST BAR ══ --}}
<div class="trust-bar">
    <div class="container">
        <div class="trust-bar__inner">
            <p class="trust-bar__label">Trusted by</p>
            <div class="trust-bar__logos">
                <span class="trust-bar__logo">Accenture</span>
                <span class="trust-bar__logo">Globe Telecom</span>
                <span class="trust-bar__logo">PLDT</span>
                <span class="trust-bar__logo">BDO Unibank</span>
                <span class="trust-bar__logo">Ayala Corp</span>
                <span class="trust-bar__logo">JG Summit</span>
            </div>
        </div>
    </div>
</div>

{{-- ══ SERVICES ══ --}}
<section class="section section--surface" id="services">
    <div class="container">
        <div class="text-center">
            <span class="section__tag">What we do</span>
            <h2 class="section__title">End-to-end outsourcing solutions</h2>
            <p class="section__subtitle">From front-line customer interactions to back-office operations, we handle every process with precision and care.</p>
        </div>
        <div class="services-grid">
            @foreach($services as $service)
            <div class="service-card">
                <span class="service-card__icon">{{ $service['icon'] }}</span>
                <h3>{{ $service['title'] }}</h3>
                <p>{{ $service['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══ WHY WEDO ══ --}}
<section class="section" id="why">
    <div class="container">
        <div class="why__inner">
            <div>
                <span class="section__tag">Why Wedo</span>
                <h2 class="section__title">Built for performance,<br>designed for partnership</h2>
                <p class="section__subtitle">We don't just fill seats — we build dedicated teams that understand your business and act as a true extension of your brand.</p>
                <ul class="why__list">
                    <li class="why__item">
                        <div class="why__item-num">01</div>
                        <div class="why__item-body">
                            <h4>Dedicated account management</h4>
                            <p>A single point of contact who knows your business inside-out, handles escalations, and proactively identifies improvement opportunities.</p>
                        </div>
                    </li>
                    <li class="why__item">
                        <div class="why__item-num">02</div>
                        <div class="why__item-body">
                            <h4>Rigorous talent selection</h4>
                            <p>Our agents go through a multi-stage screening process — skills testing, culture fit, and industry-specific training before they touch a single client interaction.</p>
                        </div>
                    </li>
                    <li class="why__item">
                        <div class="why__item-num">03</div>
                        <div class="why__item-body">
                            <h4>Real-time reporting dashboard</h4>
                            <p>See KPIs, call volume, resolution rates, and SLA adherence — live — through your personalized client portal.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="why__panel">
                <div class="why__metric">
                    <div class="why__metric-val">60%</div>
                    <div class="why__metric-label">Average cost reduction vs in-house hiring</div>
                </div>
                <div class="why__metric">
                    <div class="why__metric-val">72 hrs</div>
                    <div class="why__metric-label">Average time to deploy a new team</div>
                </div>
                <div class="why__metric">
                    <div class="why__metric-val">4.9 / 5</div>
                    <div class="why__metric-label">Average client satisfaction score</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ PROCESS ══ --}}
<section class="section section--dark" id="process">
    <div class="container">
        <div class="text-center">
            <span class="section__tag">How it works</span>
            <h2 class="section__title">From inquiry to fully operational in weeks</h2>
            <p class="section__subtitle">Our proven onboarding process makes getting started straightforward and stress-free.</p>
        </div>
        <div class="process-steps">
            @foreach($process as $step)
            <div class="process-step">
                <div class="process-step__num">{{ $loop->iteration }}</div>
                <h4>{{ $step['title'] }}</h4>
                <p>{{ $step['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══ TESTIMONIALS ══ --}}
<section class="section" id="testimonials">
    <div class="container">
        <div class="text-center">
            <span class="section__tag">Client stories</span>
            <h2 class="section__title">What our clients say</h2>
            <p class="section__subtitle">Real results from real partnerships.</p>
        </div>
        <div class="testimonials-grid">
            @foreach($testimonials as $t)
            <div class="testimonial-card">
                <div class="testimonial-card__stars">★★★★★</div>
                <p>"{{ $t['quote'] }}"</p>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar" style="background:{{ $t['color'] }}">{{ $t['initials'] }}</div>
                    <div>
                        <div class="testimonial-card__name">{{ $t['name'] }}</div>
                        <div class="testimonial-card__role">{{ $t['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══ CLIENTS ══ --}}
<section class="section section--surface" id="clients">
    <div class="container">
        <div class="text-center">
            <span class="section__tag">Who we serve</span>
            <h2 class="section__title">Trusted by organizations<br>across the Philippines</h2>
            <p class="section__subtitle">From national government agencies to private enterprises — Wedo has been delivering reliable IT and BPO solutions since 2009.</p>
        </div>

        {{-- Category tabs --}}
        <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:48px;">
            @foreach($clientGroups as $i => $group)
            <button
                onclick="showClients({{ $i }})"
                id="client-tab-{{ $i }}"
                style="
                    display:inline-flex;align-items:center;gap:8px;
                    padding:9px 20px;
                    border-radius:4px;
                    border:1.5px solid {{ $i === 0 ? 'var(--red)' : 'var(--border)' }};
                    background:{{ $i === 0 ? 'var(--red)' : 'var(--white)' }};
                    color:{{ $i === 0 ? 'var(--white)' : 'var(--ink)' }};
                    font-family:'Inter',sans-serif;
                    font-size:.85rem;font-weight:600;
                    cursor:pointer;transition:all .2s;
                "
            >
                {{ $group['icon'] }} {{ $group['category'] }}
            </button>
            @endforeach
        </div>

        {{-- Client panels --}}
        @foreach($clientGroups as $i => $group)
        <div id="client-panel-{{ $i }}" style="{{ $i !== 0 ? 'display:none;' : '' }}">
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">

                @foreach($group['clients'] as $client)
                <div style="
                    background:var(--white);
                    border:1px solid var(--border);
                    border-radius:12px;
                    overflow:hidden;
                    transition:box-shadow .22s, transform .22s;
                    display:flex;flex-direction:column;
                "
                onmouseover="this.style.boxShadow='0 10px 32px rgba(0,0,0,.10)';this.style.transform='translateY(-3px)';this.querySelector('.cl-bar').style.transform='scaleX(1)'"
                onmouseout="this.style.boxShadow='';this.style.transform='';this.querySelector('.cl-bar').style.transform='scaleX(0)'"
                >
                    {{-- Red accent bar --}}
                    <div class="cl-bar" style="height:3px;background:var(--red);transform:scaleX(0);transform-origin:left;transition:transform .25s;"></div>

                    {{-- Logo area --}}
                    <div style="
                        padding:24px 24px 16px;
                        display:flex;align-items:center;gap:16px;
                        border-bottom:1px solid var(--border);
                    ">
                        @if(!empty($client['logo']))
                            {{-- Real logo image --}}
                            <div style="
                                width:72px;height:72px;flex-shrink:0;
                                border-radius:10px;
                                background:{{ $client['logoBg'] === 'color' ? 'transparent' : 'var(--surface)' }};
                                border:1px solid var(--border);
                                display:flex;align-items:center;justify-content:center;
                                overflow:hidden;
                                padding:{{ $client['logoBg'] === 'color' ? '0' : '8px' }};
                            ">
                                <img
                                    src="{{ asset('images/' . $client['logo']) }}"
                                    alt="{{ $client['name'] }} logo"
                                    style="width:100%;height:100%;object-fit:{{ $client['logoBg'] === 'color' ? 'cover' : 'contain' }};"
                                >
                            </div>
                        @else
                            {{-- Initials badge fallback --}}
                            <div style="
                                width:72px;height:72px;flex-shrink:0;
                                border-radius:10px;
                                background:{{ $client['logoBg'] === 'red' ? 'var(--red)' : 'var(--dark)' }};
                                display:flex;align-items:center;justify-content:center;
                                font-family:'Barlow Condensed',sans-serif;
                                font-size:{{ strlen($client['initials'] ?? 'WD') > 2 ? '1rem' : '1.4rem' }};
                                font-weight:700;
                                color:var(--white);
                                letter-spacing:.02em;
                            ">{{ $client['initials'] ?? 'WD' }}</div>
                        @endif

                        {{-- Name beside logo --}}
                        <div style="flex:1;min-width:0;">
                            <h3 style="
                                font-family:'Inter',sans-serif;
                                font-size:.92rem;font-weight:700;
                                color:var(--black);line-height:1.35;
                            ">{{ $client['name'] }}</h3>
                        </div>
                    </div>

                    {{-- Details area --}}
                    <div style="padding:16px 24px 20px;flex:1;display:flex;flex-direction:column;gap:12px;">

                        @if(!empty($client['location']))
                        <div style="display:flex;align-items:flex-start;gap:7px;font-size:.8rem;color:var(--ink-3);line-height:1.45;">
                            <span style="flex-shrink:0;margin-top:1px;font-size:.85rem;">📍</span>
                            <span>{{ $client['location'] }}</span>
                        </div>
                        @endif

                        <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:auto;">
                            @foreach($client['services'] as $svc)
                            <span style="
                                font-size:.7rem;font-weight:600;
                                padding:3px 10px;border-radius:100px;
                                background:#FDF0EF;color:#C0200F;
                                letter-spacing:.02em;white-space:nowrap;
                            ">{{ $svc }}</span>
                            @endforeach
                        </div>

                    </div>
                </div>
                @endforeach

            </div>
        </div>
        @endforeach

    </div>
</section>

<script>
function showClients(idx) {
    document.querySelectorAll('[id^="client-panel-"]').forEach((p, i) => {
        p.style.display = i === idx ? 'block' : 'none';
    });
    document.querySelectorAll('[id^="client-tab-"]').forEach((t, i) => {
        if (i === idx) {
            t.style.background = 'var(--red)';
            t.style.color = 'var(--white)';
            t.style.borderColor = 'var(--red)';
        } else {
            t.style.background = 'var(--white)';
            t.style.color = 'var(--ink)';
            t.style.borderColor = 'var(--border)';
        }
    });
}
</script>

{{-- ══ CTA BAND ══ --}}
<div class="cta-band">
    <div class="container">
        <div class="cta-band__inner">
            <div>
                <h2>Ready to scale your team without the overhead?</h2>
                <p>Talk to a Wedo specialist today — no obligation, just a conversation.</p>
            </div>
            <a href="#contact" class="btn-white">
                Schedule a call
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>

{{-- ══ CONTACT ══ --}}
<section class="section" id="contact">
    <div class="container">
        <div class="contact__inner">
            <div class="contact__info">
                <span class="section__tag">Get in touch</span>
                <h2>Let's talk about your outsourcing needs</h2>
                <p>Whether you need 2 agents or 200, we'll design a solution that fits your business perfectly. We typically respond within one business hour.</p>
                <div class="contact__detail">
                    <div class="contact__detail-icon">📞</div>
                    <div>
                        <div class="contact__detail-label">Phone</div>
                        <div class="contact__detail-text">+63 967 378 4000</div>
                    </div>
                </div>
                <div class="contact__detail">
                    <div class="contact__detail-icon">✉️</div>
                    <div>
                        <div class="contact__detail-label">Email</div>
                        <div class="contact__detail-text">admin@wedoinc.ph</div>
                    </div>
                </div>
                <div class="contact__detail">
                    <div class="contact__detail-icon">📍</div>
                    <div>
                        <div class="contact__detail-label">Address</div>
                        <div class="contact__detail-text">Unit 1901 Antel Global Corporate Center,<br>Julia Vargas Ave, Ortigas Center, Pasig City</div>
                    </div>
                </div>
            </div>
            <div class="contact__form">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-error">Please fix the errors below and try again.</div>
                @endif
                <form action="{{ route('contact.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First name</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="Juan" required>
                            @error('first_name')<span style="color:#E8291C;font-size:.78rem">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last name</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder="dela Cruz" required>
                            @error('last_name')<span style="color:#E8291C;font-size:.78rem">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Work email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="juan@company.com" required>
                        @error('email')<span style="color:#E8291C;font-size:.78rem">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="company">Company name</label>
                        <input type="text" id="company" name="company" value="{{ old('company') }}" placeholder="Acme Corp">
                    </div>
                    <div class="form-group">
                        <label for="service">Service of interest</label>
                        <select id="service" name="service">
                            <option value="">Select a service...</option>
                            <option value="customer_support">Customer Support</option>
                            <option value="back_office">Back-Office Operations</option>
                            <option value="finance">Finance & Accounting</option>
                            <option value="it_support">IT & Tech Support</option>
                            <option value="hr">HR Solutions</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Tell us about your needs</label>
                        <textarea id="message" name="message" placeholder="Describe your team size, goals, and timeline...">{{ old('message') }}</textarea>
                        @error('message')<span style="color:#E8291C;font-size:.78rem">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn-primary" style="width:100%;justify-content:center;font-size:1rem;padding:15px 28px;">
                        Send inquiry
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
