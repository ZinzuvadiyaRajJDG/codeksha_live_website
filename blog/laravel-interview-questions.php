<?php @include __DIR__ . '/../inc/tracker.php'; /* analytics */ ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Laravel Interview Questions and Answers for Freshers (2026)</title>
    <meta name="description" content="41 Laravel interview questions and answers with code: routing, middleware, Eloquent, N+1, validation, security, queues and the service container." />
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <link rel="canonical" href="https://codeksha.com/blog/laravel-interview-questions/" />

    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Codeksha" />
    <meta property="og:title" content="Laravel Interview Questions and Answers for Freshers (2026)" />
    <meta property="og:description" content="41 Laravel interview questions and answers with code: routing, middleware, Eloquent, N+1, validation, security, queues and the service container." />
    <meta property="og:url" content="https://codeksha.com/blog/laravel-interview-questions/" />
    <meta property="og:image" content="https://codeksha.com/Images/blog/live/laravel-interview-questions.webp" />
    <meta property="og:locale" content="en_IN" />
    <meta property="article:published_time" content="2026-12-18" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Laravel Interview Questions and Answers for Freshers (2026)" />
    <meta name="twitter:description" content="41 Laravel interview questions and answers with code: routing, middleware, Eloquent, N+1, validation, security, queues and the service container." />
    <meta name="twitter:image" content="https://codeksha.com/Images/blog/live/laravel-interview-questions.webp" />

    <?php require __DIR__ . '/../inc/partials/head.php'; ?>
    <link rel="stylesheet" href="/assets/blog-extras.css?v=2" />

    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://codeksha.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Blog",
      "item": "https://codeksha.com/blog/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Laravel Interview Questions",
      "item": "https://codeksha.com/blog/laravel-interview-questions/"
    }
  ]
}
    </script>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "Laravel Interview Questions and Answers (2026)",
  "description": "41 Laravel interview questions and answers with code: routing, middleware, Eloquent, N+1, validation, security, queues and the service container.",
  "image": "https://codeksha.com/Images/blog/live/laravel-interview-questions.webp",
  "datePublished": "2026-12-18",
  "dateModified": "2026-12-18",
  "author": {
    "@type": "Organization",
    "name": "Codeksha",
    "url": "https://codeksha.com/"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Codeksha",
    "logo": {
      "@type": "ImageObject",
      "url": "https://codeksha.com/Images/logo/dark_logo.png"
    }
  },
  "mainEntityOfPage": "https://codeksha.com/blog/laravel-interview-questions/",
  "inLanguage": "en-IN",
  "keywords": "laravel interview questions, laravel interview questions for freshers, laravel interview questions and answers, eloquent interview questions, php laravel interview questions"
}
    </script>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What are the most asked Laravel interview questions for freshers?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "MVC, the request lifecycle, routing and named routes, middleware, migrations, Eloquent relationships, the N+1 problem, mass assignment, validation and CSRF protection. All of these are covered above."
      }
    },
    {
      "@type": "Question",
      "name": "Do I need to know core PHP before learning Laravel?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Laravel is written in PHP and relies on OOP, namespaces and Composer. Without solid PHP basics, Laravel feels like magic and debugging is hard. Most interviewers test core PHP first."
      }
    },
    {
      "@type": "Question",
      "name": "Is Laravel still in demand?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Laravel remains the most widely used PHP framework and is common in agencies, startups and product companies that build web apps and admin panels. Check the job listings in your city to see the demand where you want to work."
      }
    },
    {
      "@type": "Question",
      "name": "Which is better for a fresher: Laravel or Node.js?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Both lead to backend jobs. Laravel is quicker to become productive in for CRUD apps and admin panels, and many local agencies use PHP. Node.js suits you if you want to use JavaScript on both frontend and backend. Pick one, learn it properly, then explore the other."
      }
    },
    {
      "@type": "Question",
      "name": "How long does it take to learn Laravel for interviews?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "If you already know PHP and MySQL, about four to six weeks of regular practice is enough to build a CRUD project and answer common interview questions."
      }
    }
  ]
}
    </script>
  </head>
  <body>
<?php require __DIR__ . "/../inc/partials/gtm-body.php"; ?>
    <?php $ck_active = 'blog'; require __DIR__ . '/../inc/partials/nav.php'; ?>

    <!-- POST HERO -->
    <section class="post-hero">
      <div class="container">
        <p class="breadcrumb"><a href="/">Home</a> / <a href="/blog/">Blog</a> / Web Development</p>
        <span class="post-cat">Web Development</span>
        <h1>Laravel Interview Questions and Answers (2026)</h1>
        <div class="post-meta">
          <span><i class="fa-regular fa-calendar"></i> December 18, 2026</span>
          <span><i class="fa-regular fa-clock"></i> 17 min read</span>
          <span><i class="fa-solid fa-building"></i> Codeksha Team</span>
        </div>
      </div>
    </section>

    <!-- POST BODY -->
    <section class="post-body-section">
      <div class="container">
        <div class="post-layout">
          <div class="post-body">
            <div class="post-feature-img"><img src="/Images/blog/live/laravel-interview-questions.webp" alt="Laravel interview questions and answers on routing, Eloquent, middleware and Artisan" width="1200" height="630" fetchpriority="high"></div>

            <details class="post-toc-mobile">
              <summary>In this guide</summary>
              <ul><li><a href="#basics">Laravel basics</a></li><li><a href="#routing">Routing, controllers and middleware</a></li><li><a href="#eloquent">Eloquent ORM and database</a></li><li><a href="#security">Validation, authentication and security</a></li><li><a href="#advanced">Advanced concepts</a></li><li><a href="#coding">Coding questions</a></li><li><a href="#how-to-prepare">How to prepare</a></li><li><a href="#faq">FAQs</a></li></ul>
            </details>

<p>Laravel is the most widely used PHP framework, so if you apply for a PHP or full stack role, expect a Laravel round. Interviewers rarely want definitions alone. They want to know that you have built something: a route, a controller, a model with relationships, a validated form, and that you know what happens to a request between the URL and the response. This guide has <strong>41 Laravel interview questions and answers</strong> covering exactly that.</p>
<p>Answers are short enough to say in under a minute, with code where it helps. The questions assume you know core PHP and OOP. If your PHP basics are shaky, start with our <a href="/blog/backend-developer-roadmap/">backend developer roadmap</a> and come back.</p>

<div class="stat-grid">
  <div class="stat-card"><strong>41</strong><span>questions with answers</span></div>
  <div class="stat-card"><strong>6</strong><span>groups: basics, routing, Eloquent, security, advanced, coding</span></div>
  <div class="stat-card"><strong>Laravel 11+</strong><span>notes on the newer application structure</span></div>
</div>

<div class="post-takeaways">
  <p class="post-takeaways-title"><i class="fa-solid fa-bolt"></i> Before you start</p>
  <ul class="learn-checklist">
    <li><i class="fa-solid fa-circle-check"></i> <span>MVC, routing, Eloquent relationships and validation are asked in nearly every fresher Laravel interview.</span></li>
    <li><i class="fa-solid fa-circle-check"></i> <span>Be ready to explain the N+1 query problem and mass assignment. They separate people who have built apps from people who have read tutorials.</span></li>
    <li><i class="fa-solid fa-circle-check"></i> <span>Keep one CRUD project you can walk through: its routes, models, migrations and how you validated input.</span></li>
  </ul>
</div>
<p><button type="button" class="link-btn" data-qa-toggle="open">Expand all</button> &nbsp; <button type="button" class="link-btn" data-qa-toggle="close">Collapse all</button></p>
<h2 id="basics" class="qa-group-head">Laravel basics <span class="qa-count">8 questions</span></h2>
<details class="qa" id="q1" open><summary><span class="qa-n">1</span><span class="qa-q">What is Laravel and why is it popular?</span></summary><div class="qa-a"><p>Laravel is an open-source PHP framework for building web applications and APIs, following the MVC pattern. It is popular because it ships with most of what an app needs (routing, an ORM, templating, validation, authentication scaffolding, queues, testing tools) with readable syntax and excellent documentation, and has a large community and ecosystem.</p></div></details>
<details class="qa" id="q2"><summary><span class="qa-n">2</span><span class="qa-q">What is MVC and how does Laravel follow it?</span></summary><div class="qa-a"><ul><li><strong>Model</strong>: data and business rules. In Laravel, Eloquent models in <code>app/Models</code>.</li><li><strong>View</strong>: what the user sees. Blade templates in <code>resources/views</code>.</li><li><strong>Controller</strong>: receives the request, talks to models and returns a view or JSON. Lives in <code>app/Http/Controllers</code>.</li></ul><p>Keeping these apart makes code easier to test and change.</p></div></details>
<details class="qa" id="q3"><summary><span class="qa-n">3</span><span class="qa-q">Explain the Laravel request lifecycle.</span></summary><div class="qa-a"><p>Every request enters through <code>public/index.php</code>, which loads the Composer autoloader and bootstraps the application. The HTTP kernel runs global middleware, the router matches the URL to a route, route middleware runs (for example authentication), then the controller or closure handles the request. The response travels back out through the middleware and is sent to the browser.</p></div></details>
<details class="qa" id="q4"><summary><span class="qa-n">4</span><span class="qa-q">What is Artisan? Name some commands you use.</span></summary><div class="qa-a"><p>Artisan is Laravel's command-line tool. Common commands:</p><pre><code>php artisan serve                 # local dev server
php artisan make:model Course -mc  # model + migration + controller
php artisan migrate               # run migrations
php artisan route:list            # list all routes
php artisan tinker                # interactive shell
php artisan optimize:clear        # clear cached config, routes, views</code></pre></div></details>
<details class="qa" id="q5"><summary><span class="qa-n">5</span><span class="qa-q">What is Blade?</span></summary><div class="qa-a"><p>Blade is Laravel's templating engine. It compiles templates to plain PHP and caches them. It gives you layouts and components, <code>@if</code>, <code>@foreach</code>, <code>@csrf</code> and <code>{{ $var }}</code> output, which escapes HTML automatically to prevent XSS. <code>{!! $var !!}</code> prints raw HTML and should only be used for trusted content.</p></div></details>
<details class="qa" id="q6"><summary><span class="qa-n">6</span><span class="qa-q">What is the <code>.env</code> file and how is it different from config files?</span></summary><div class="qa-a"><p><code>.env</code> holds environment-specific values such as database passwords, API keys and <code>APP_DEBUG</code>. It should never be committed to Git. Files in <code>config/</code> read those values with <code>env()</code> and give them defaults. In application code, use <code>config('app.name')</code>, not <code>env()</code>: after <code>php artisan config:cache</code>, the <code>.env</code> file is no longer loaded, so <code>env()</code> calls outside config files return <code>null</code>.</p></div></details>
<details class="qa" id="q7"><summary><span class="qa-n">7</span><span class="qa-q">What are migrations and why use them?</span></summary><div class="qa-a"><p>Migrations are version control for the database schema. Each migration is a PHP class that creates or changes tables, so every developer and server can build the same schema with <code>php artisan migrate</code> and undo it with <code>migrate:rollback</code>.</p><pre><code>Schema::create('courses', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->unsignedInteger('duration_months');
    $table->timestamps();
});</code></pre></div></details>
<details class="qa" id="q8"><summary><span class="qa-n">8</span><span class="qa-q">What are seeders and factories?</span></summary><div class="qa-a"><p><strong>Seeders</strong> insert data into the database, for example an admin user or a list of categories. <strong>Factories</strong> generate fake model data with Faker, which is useful for testing and filling a development database. <code>php artisan db:seed</code> runs the seeders.</p></div></details>
<h2 id="routing" class="qa-group-head">Routing, controllers and middleware <span class="qa-count">7 questions</span></h2>
<details class="qa" id="q9"><summary><span class="qa-n">9</span><span class="qa-q">How do you define routes in Laravel?</span></summary><div class="qa-a"><p>Web routes go in <code>routes/web.php</code> (with sessions, cookies and CSRF protection) and API routes in <code>routes/api.php</code>. In Laravel 11 and later, <code>api.php</code> is not created by default; <code>php artisan install:api</code> adds it.</p><pre><code>Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::post('/enquiry', [EnquiryController::class, 'store']);</code></pre></div></details>
<details class="qa" id="q10"><summary><span class="qa-n">10</span><span class="qa-q">What are named routes and why use them?</span></summary><div class="qa-a"><p>A named route lets you generate URLs with <code>route('courses.index')</code> instead of hard-coding paths. If the URL changes later, you edit one route definition and every link and redirect keeps working.</p></div></details>
<details class="qa" id="q11"><summary><span class="qa-n">11</span><span class="qa-q">What is route model binding?</span></summary><div class="qa-a"><p>Laravel automatically fetches a model when a route parameter name matches a type-hinted variable. If no record is found, it returns a 404.</p><pre><code>Route::get('/courses/{course}', function (Course $course) {
    return view('courses.show', compact('course'));
});</code></pre></div></details>
<details class="qa" id="q12"><summary><span class="qa-n">12</span><span class="qa-q">What is a resource controller?</span></summary><div class="qa-a"><p>A controller with the seven standard CRUD methods: <code>index</code>, <code>create</code>, <code>store</code>, <code>show</code>, <code>edit</code>, <code>update</code> and <code>destroy</code>. <code>Route::resource('courses', CourseController::class)</code> registers all seven routes in one line. <code>Route::apiResource</code> skips <code>create</code> and <code>edit</code>, which only return HTML forms.</p></div></details>
<details class="qa" id="q13"><summary><span class="qa-n">13</span><span class="qa-q">What is middleware? Give examples.</span></summary><div class="qa-a"><p>Middleware filters HTTP requests before (or after) they reach your controller. Examples: <code>auth</code> (only logged-in users), <code>guest</code>, <code>throttle</code> (rate limiting) and CSRF verification. You can write your own, for example to check that a user is an admin.</p><pre><code>Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class);
});</code></pre></div></details>
<details class="qa" id="q14"><summary><span class="qa-n">14</span><span class="qa-q">Where do you register middleware in Laravel 11 and later?</span></summary><div class="qa-a"><p>In <code>bootstrap/app.php</code>, using the <code>withMiddleware()</code> method. Older versions used <code>app/Http/Kernel.php</code>, which no longer exists in new Laravel 11+ applications. Mentioning this shows you have worked with a recent version.</p></div></details>
<details class="qa" id="q15"><summary><span class="qa-n">15</span><span class="qa-q">What is a single action controller?</span></summary><div class="qa-a"><p>A controller with only an <code>__invoke</code> method, used when a controller does one thing. You register it without a method name: <code>Route::post('/subscribe', SubscribeController::class)</code>.</p></div></details>
<h2 id="eloquent" class="qa-group-head">Eloquent ORM and database <span class="qa-count">9 questions</span></h2>
<p>Eloquent questions are the heart of most Laravel interviews.</p>
<details class="qa" id="q16"><summary><span class="qa-n">16</span><span class="qa-q">What is Eloquent?</span></summary><div class="qa-a"><p>Eloquent is Laravel's ORM (Object-Relational Mapper). Each database table has a model class, and each row is an object. You query and save data with PHP methods instead of writing SQL by hand.</p><pre><code>$courses = Course::where('duration_months', '&lt;=', 3)->orderBy('title')->get();

$course = new Course;
$course->title = 'UI/UX Design';
$course->save();</code></pre></div></details>
<details class="qa" id="q17"><summary><span class="qa-n">17</span><span class="qa-q">What is the difference between Eloquent and the Query Builder?</span></summary><div class="qa-a"><p>The Query Builder (<code>DB::table('courses')</code>) builds SQL fluently and returns plain objects. Eloquent sits on top of it and returns model objects with relationships, accessors, events and casts. Eloquent is more convenient; the Query Builder can be lighter for large reports or bulk operations.</p></div></details>
<details class="qa" id="q18"><summary><span class="qa-n">18</span><span class="qa-q">Explain the main Eloquent relationships.</span></summary><div class="qa-a"><ul><li><code>hasOne</code> / <code>belongsTo</code>: one-to-one, such as a user and a profile.</li><li><code>hasMany</code> / <code>belongsTo</code>: one-to-many, such as a course and its batches.</li><li><code>belongsToMany</code>: many-to-many through a pivot table, such as students and courses.</li><li><code>hasManyThrough</code>: reach distant records through an intermediate model.</li><li>Polymorphic (<code>morphMany</code>, <code>morphTo</code>): one model belongs to several types, such as comments on posts and videos.</li></ul><pre><code>class Course extends Model {
    public function batches() {
        return $this->hasMany(Batch::class);
    }
}</code></pre></div></details>
<details class="qa" id="q19"><summary><span class="qa-n">19</span><span class="qa-q">What is the N+1 query problem and how do you fix it?</span></summary><div class="qa-a"><p>If you load 50 courses and then access <code>$course->batches</code> in a loop, Laravel runs 1 query for the courses plus 50 more, one per course. Fix it with <strong>eager loading</strong>, which loads all the batches in one extra query:</p><pre><code>$courses = Course::with('batches')->get();   // 2 queries, not 51</code></pre><p>You can call <code>Model::preventLazyLoading()</code> in development to make Laravel throw an error whenever lazy loading happens.</p></div></details>
<details class="qa" id="q20"><summary><span class="qa-n">20</span><span class="qa-q">What is mass assignment and how do you protect against it?</span></summary><div class="qa-a"><p>Mass assignment is creating or updating a model from an array, such as <code>Course::create($request->all())</code>. If a user adds an extra field like <code>is_admin</code> to the form, it could be saved. Protect against this by listing allowed fields in <code>$fillable</code> (or blocked ones in <code>$guarded</code>), and by passing only validated data.</p><pre><code>protected $fillable = ['title', 'duration_months'];

Course::create($request->validated());</code></pre></div></details>
<details class="qa" id="q21"><summary><span class="qa-n">21</span><span class="qa-q">What are soft deletes?</span></summary><div class="qa-a"><p>With the <code>SoftDeletes</code> trait and a <code>deleted_at</code> column, <code>delete()</code> sets a timestamp instead of removing the row. Normal queries skip soft-deleted rows; <code>withTrashed()</code> includes them, <code>restore()</code> brings one back and <code>forceDelete()</code> removes it permanently.</p></div></details>
<details class="qa" id="q22"><summary><span class="qa-n">22</span><span class="qa-q">What are accessors, mutators and casts?</span></summary><div class="qa-a"><p>An <strong>accessor</strong> changes a value when you read it, a <strong>mutator</strong> when you set it. In current Laravel both are defined with a method returning <code>Attribute::make(get: ..., set: ...)</code>. <strong>Casts</strong> convert column values automatically, for example a JSON column to an array or a date string to a Carbon date object.</p></div></details>
<details class="qa" id="q23"><summary><span class="qa-n">23</span><span class="qa-q">What are query scopes?</span></summary><div class="qa-a"><p>Scopes package reusable query conditions in the model. A local scope method like <code>scopeActive($query)</code> lets you write <code>Course::active()->get()</code>. Global scopes apply to every query on a model (soft deletes are implemented as one).</p></div></details>
<details class="qa" id="q24"><summary><span class="qa-n">24</span><span class="qa-q">How do you use database transactions in Laravel?</span></summary><div class="qa-a"><p>Wrap related writes in <code>DB::transaction()</code>. If any exception is thrown inside, all changes are rolled back, so you never end up with half-saved data, such as a payment saved without its enrolment.</p><pre><code>DB::transaction(function () use ($data) {
    $student = Student::create($data['student']);
    $student->enrolments()->create($data['enrolment']);
});</code></pre></div></details>
<h2 id="security" class="qa-group-head">Validation, authentication and security <span class="qa-count">6 questions</span></h2>
<details class="qa" id="q25"><summary><span class="qa-n">25</span><span class="qa-q">How do you validate a request in Laravel?</span></summary><div class="qa-a"><p>Call <code>$request->validate()</code> in the controller, or move the rules into a <strong>Form Request</strong> class (<code>php artisan make:request StoreEnquiryRequest</code>) to keep controllers thin. If validation fails, Laravel redirects back with errors and old input (or returns a 422 JSON response for API requests).</p><pre><code>$data = $request->validate([
    'name'  => 'required|string|max:100',
    'phone' => 'required|digits:10',
    'email' => 'nullable|email',
]);</code></pre></div></details>
<details class="qa" id="q26"><summary><span class="qa-n">26</span><span class="qa-q">How does Laravel protect against CSRF?</span></summary><div class="qa-a"><p>Laravel generates a CSRF token per user session and checks it on every <code>POST</code>, <code>PUT</code>, <code>PATCH</code> and <code>DELETE</code> request to web routes. In Blade forms, add <code>@csrf</code> to include the hidden token field. Requests without a valid token get a 419 error.</p></div></details>
<details class="qa" id="q27"><summary><span class="qa-n">27</span><span class="qa-q">How does Laravel prevent SQL injection and XSS?</span></summary><div class="qa-a"><p>Eloquent and the Query Builder use PDO parameter binding, so user input is never inserted directly into SQL. Be careful with raw methods like <code>whereRaw()</code>: pass values as bindings, never by joining strings. For XSS, Blade's <code>{{ }}</code> escapes output automatically.</p></div></details>
<details class="qa" id="q28"><summary><span class="qa-n">28</span><span class="qa-q">What authentication options does Laravel offer?</span></summary><div class="qa-a"><p>Laravel's starter kits scaffold login, registration, password reset and email verification. <strong>Sanctum</strong> handles API tokens and SPA authentication, and <strong>Passport</strong> provides a full OAuth2 server when third-party apps need access. For most projects, a starter kit plus Sanctum is enough.</p></div></details>
<details class="qa" id="q29"><summary><span class="qa-n">29</span><span class="qa-q">What are gates and policies?</span></summary><div class="qa-a"><p>Both handle authorisation (what a logged-in user is allowed to do). <strong>Gates</strong> are closures for simple checks. <strong>Policies</strong> are classes that group the rules for one model, such as <code>CoursePolicy::update()</code>. You check them with <code>$this->authorize('update', $course)</code>, <code>Gate::allows()</code> or <code>@can</code> in Blade.</p></div></details>
<details class="qa" id="q30"><summary><span class="qa-n">30</span><span class="qa-q">How do you hash passwords in Laravel?</span></summary><div class="qa-a"><p>With the <code>Hash</code> facade, which uses bcrypt by default: <code>Hash::make($password)</code> to store and <code>Hash::check($plain, $hashed)</code> to verify. Recent versions can also do this automatically with a <code>'password' =&gt; 'hashed'</code> cast on the model. Never store plain-text passwords or use MD5.</p></div></details>
<h2 id="advanced" class="qa-group-head">Advanced concepts <span class="qa-count">7 questions</span></h2>
<p>These come up more for candidates with project experience, but freshers who answer them stand out.</p>
<details class="qa" id="q31"><summary><span class="qa-n">31</span><span class="qa-q">What is the service container?</span></summary><div class="qa-a"><p>The service container is Laravel's tool for managing class dependencies and performing <strong>dependency injection</strong>. When a controller type-hints a class in its constructor or method, the container builds that class and its own dependencies automatically. You can bind an interface to a concrete class so you can swap implementations, for example a payment gateway.</p></div></details>
<details class="qa" id="q32"><summary><span class="qa-n">32</span><span class="qa-q">What are service providers?</span></summary><div class="qa-a"><p>Service providers are where an application is bootstrapped: they register bindings in the container and set things up in their <code>register()</code> and <code>boot()</code> methods. Your own setup code usually goes in <code>AppServiceProvider</code>.</p></div></details>
<details class="qa" id="q33"><summary><span class="qa-n">33</span><span class="qa-q">What are facades?</span></summary><div class="qa-a"><p>Facades give a static-looking interface to services in the container, such as <code>Cache::get()</code>, <code>Route::get()</code> or <code>Mail::to()</code>. Behind the scenes they resolve the real object from the container, so they stay testable: you can fake them in tests with methods like <code>Mail::fake()</code>.</p></div></details>
<details class="qa" id="q34"><summary><span class="qa-n">34</span><span class="qa-q">What are queues and jobs?</span></summary><div class="qa-a"><p>Queues move slow work, such as sending emails, resizing images or calling external APIs, out of the request so the user gets a fast response. You create a job class, dispatch it with <code>SendWelcomeEmail::dispatch($user)</code>, and a worker (<code>php artisan queue:work</code>) processes it in the background using a driver like database or Redis.</p></div></details>
<details class="qa" id="q35"><summary><span class="qa-n">35</span><span class="qa-q">What are events and listeners?</span></summary><div class="qa-a"><p>Events let one part of the app announce that something happened, such as <code>StudentEnrolled</code>, and listeners react to it: send a welcome email, notify the counsellor, update a report. This keeps the code that creates the enrolment separate from everything that should follow it. Listeners can be queued.</p></div></details>
<details class="qa" id="q36"><summary><span class="qa-n">36</span><span class="qa-q">How do you schedule tasks in Laravel?</span></summary><div class="qa-a"><p>Define scheduled commands in code instead of many cron entries. In Laravel 11 and later this is usually done in <code>routes/console.php</code>, for example <code>Schedule::command('reports:daily')->dailyAt('07:00')</code>. On the server, one cron entry runs <code>php artisan schedule:run</code> every minute.</p></div></details>
<details class="qa" id="q37"><summary><span class="qa-n">37</span><span class="qa-q">How do you improve the performance of a Laravel app?</span></summary><div class="qa-a"><ul><li>Eager load relationships and select only the columns you need.</li><li>Add database indexes for columns you filter and sort on.</li><li>Cache expensive queries with <code>Cache::remember()</code>.</li><li>Run <code>php artisan optimize</code> in production to cache config, routes and views.</li><li>Move slow work to queues, and paginate large lists.</li></ul></div></details>
<h2 id="coding" class="qa-group-head">Coding questions <span class="qa-count">4 questions</span></h2>
<p>Write these yourself in a fresh Laravel project before reading the answers.</p>
<details class="qa" id="q38"><summary><span class="qa-n">38</span><span class="qa-q">Get all courses with more than 2 batches, with the batch count.</span></summary><div class="qa-a"><pre><code>$courses = Course::withCount('batches')
    ->having('batches_count', '>', 2)
    ->get();</code></pre><p><code>withCount</code> adds a <code>batches_count</code> attribute without loading every batch. <code>has('batches', '>', 2)</code> is another way to filter.</p></div></details>
<details class="qa" id="q39"><summary><span class="qa-n">39</span><span class="qa-q">Return paginated JSON from an API route.</span></summary><div class="qa-a"><pre><code>Route::get('/courses', function () {
    return Course::select('id', 'title')->paginate(10);
});</code></pre><p>Laravel converts the paginator to JSON with <code>data</code>, links and page details. For full control over the output shape, use an API Resource class.</p></div></details>
<details class="qa" id="q40"><summary><span class="qa-n">40</span><span class="qa-q">Write a middleware that only lets admins through.</span></summary><div class="qa-a"><pre><code>public function handle(Request $request, Closure $next)
{
    if (! $request->user()?->is_admin) {
        abort(403);
    }
    return $next($request);
}</code></pre></div></details>
<details class="qa" id="q41"><summary><span class="qa-n">41</span><span class="qa-q">Update a record or create it if it does not exist.</span></summary><div class="qa-a"><pre><code>Enquiry::updateOrCreate(
    ['phone' => $data['phone']],               // match on
    ['name' => $data['name'], 'course' => $data['course']]  // values to set
);</code></pre><p><code>firstOrCreate</code> is similar but does not update an existing record.</p></div></details>

<h2 id="how-to-prepare">How to Prepare for a Laravel Interview</h2>
<ol class="post-steps">
  <li><strong>Build one complete CRUD app.</strong> For example a course or enquiry manager with login, relationships, validation, file upload and pagination. Most interview questions map to something in it.</li>
  <li><strong>Revise core PHP and OOP.</strong> Classes, interfaces, traits, namespaces and Composer come up before the Laravel questions. Our <a href="/blog/story-of-php/">story of PHP</a> gives useful background.</li>
  <li><strong>Know SQL, not just Eloquent.</strong> Be ready to write a JOIN or GROUP BY by hand and explain indexes. Laravel interviews often include a database round.</li>
  <li><strong>Learn Git and deployment basics.</strong> Being able to say how you deployed your project (server, environment file, migrations, queue worker) is a strong signal. The <a href="/blog/full-stack-developer-roadmap/">full stack developer roadmap</a> shows where this fits.</li>
  <li><strong>Read the official documentation.</strong> The <a href="https://laravel.com/docs" target="_blank" rel="noopener">Laravel docs</a> are clear and up to date, and interviewers often take questions straight from them.</li>
</ol>

<div class="post-callout">Learning Laravel in Rajkot? Codeksha's <a href="/course/backend-development/">Backend Development course</a> covers PHP, MySQL and a framework track where you pick Laravel, CodeIgniter or Node.js, with REST APIs and security, through live classroom training. The <a href="/course/full-stack-web-development/">Full Stack Web Development course</a> adds the frontend and deployment. See a class first with a <a href="/book-demo/#course=backend-development">free demo</a>.</div>

<h2 id="faq">Frequently Asked Questions</h2>
<h3>What are the most asked Laravel interview questions for freshers?</h3>
<p>MVC, the request lifecycle, routing and named routes, middleware, migrations, Eloquent relationships, the N+1 problem, mass assignment, validation and CSRF protection. All of these are covered above.</p>
<h3>Do I need to know core PHP before learning Laravel?</h3>
<p>Yes. Laravel is written in PHP and relies on OOP, namespaces and Composer. Without solid PHP basics, Laravel feels like magic and debugging is hard. Most interviewers test core PHP first.</p>
<h3>Is Laravel still in demand?</h3>
<p>Laravel remains the most widely used PHP framework and is common in agencies, startups and product companies that build web apps and admin panels. Check the job listings in your city to see the demand where you want to work.</p>
<h3>Which is better for a fresher: Laravel or Node.js?</h3>
<p>Both lead to backend jobs. Laravel is quicker to become productive in for CRUD apps and admin panels, and many local agencies use PHP. Node.js suits you if you want to use JavaScript on both frontend and backend. Pick one, learn it properly, then explore the other.</p>
<h3>How long does it take to learn Laravel for interviews?</h3>
<p>If you already know PHP and MySQL, about four to six weeks of regular practice is enough to build a CRUD project and answer common interview questions.</p>

            <div class="post-cta-box">
              <h3>Want to Learn Laravel and Backend Development With a Mentor?</h3>
              <p>Codeksha's <a href="/course/backend-development/">Backend Development course</a> in Rajkot covers PHP, MySQL, a framework track (Laravel, CodeIgniter or Node.js) and REST APIs through live classes and real projects. Book a free demo class and see a session for yourself.</p>
              <div class="cta-actions">
              <a href="/book-demo/#course=backend-development" class="hero-enroll-btn">
                <span>Book a Free Demo Class</span>
                <div class="arrow-btn-circle"><i data-lucide="arrow-right"></i></div>
              </a>
              <?php require __DIR__ . '/../inc/partials/cta-buttons.php'; ?>
              </div>
            </div>

            <div class="post-lead-inline" id="get-in-touch">
              <?php $lf_course = 'Backend Development'; $lf_id = 'lflaravelint'; $lf_title = 'Get Syllabus, Fees &amp; a Free Demo'; $lf_sub = 'Tell us your number and a Codeksha counsellor will call you back about the Backend Development course in Rajkot.'; require __DIR__ . '/../inc/partials/lead-form.php'; ?>
            </div>

            <div class="post-tags">
            <span class="post-tag">Laravel</span>
            <span class="post-tag">PHP</span>
            <span class="post-tag">Interview Questions</span>
            <span class="post-tag">Eloquent</span>
            <span class="post-tag">Backend</span>
            </div>
            <div class="post-share-row">
              <span>Share:</span>
              <a href="https://www.linkedin.com/company/codeksha/" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
              <a href="https://x.com/TeamCodeksha" target="_blank" rel="noopener noreferrer" aria-label="Share on Twitter"><i class="fa-brands fa-x-twitter"></i></a>
              <a href="https://www.instagram.com/codeksha_official" target="_blank" rel="noopener noreferrer" aria-label="Share on Instagram"><i class="fa-brands fa-instagram"></i></a>
            </div>
          </div>

          <aside class="post-sidebar has-lead">
            <div class="sidebar-card sidebar-toc">
              <h4><i class="fa-solid fa-list-ul"></i> Table of Contents</h4>
              <ul class="toc-list">
                <li><a href="#basics">Laravel basics</a></li>
                <li><a href="#routing">Routing, controllers and middleware</a></li>
                <li><a href="#eloquent">Eloquent ORM and database</a></li>
                <li><a href="#security">Validation, authentication and security</a></li>
                <li><a href="#advanced">Advanced concepts</a></li>
                <li><a href="#coding">Coding questions</a></li>
                <li><a href="#how-to-prepare">How to prepare</a></li>
                <li><a href="#faq">FAQs</a></li>
                </ul>
            </div>
            <div class="sidebar-lead">
              <div class="sidebar-card sidebar-actions">
                <h4>Talk to Codeksha</h4>
                <p>Questions about the course, fees or batches?</p>
                <a class="ck-btn ck-btn-blue" href="/book-demo/#course=backend-development">Book a Free Demo</a>
                <?php require __DIR__ . '/../inc/partials/cta-buttons.php'; ?>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </section>

    <!-- RELATED POSTS -->
    <section class="blog-section" style="background:#f8fafc; padding-top:0;">
      <div class="container">
        <div class="section-header">
          <span class="sub-title">KEEP READING</span>
          <h2>Related <span>Articles</span></h2>
        </div>
        <div class="blog-grid">
          <a href="/blog/backend-developer-roadmap/" class="blog-card" style="text-decoration:none;">
            <div class="blog-card-img"><img src="/Images/blog/live/backend-developer-roadmap.webp" alt="Backend Developer Roadmap 2026: What to Learn, in Order" loading="lazy" width="1200" height="630"></div>
            <div class="blog-card-body">
              <span class="blog-card-cat">Web Development</span>
              <h3>Backend Developer Roadmap 2026: What to Learn, in Order</h3>
              <p>A step-by-step backend developer roadmap: language, databases, APIs, security and deployment, with time estimates and projects for each phase.</p>
              <div class="blog-card-meta"><span>8 min read</span><span>Read more &rarr;</span></div>
            </div>
          </a>
          <a href="/blog/mongodb-interview-questions/" class="blog-card" style="text-decoration:none;">
            <div class="blog-card-img"><img src="/Images/blog/live/mongodb-interview-questions.webp" alt="MongoDB Interview Questions and Answers for Freshers (2026)" loading="lazy" width="1200" height="630"></div>
            <div class="blog-card-body">
              <span class="blog-card-cat">Web Development</span>
              <h3>MongoDB Interview Questions and Answers for Freshers (2026)</h3>
              <p>25 MongoDB interview questions with clear answers: CRUD, indexes, aggregation, schema design, replication, sharding and transactions.</p>
              <div class="blog-card-meta"><span>10 min read</span><span>Read more &rarr;</span></div>
            </div>
          </a>
          <a href="/blog/php-backend-training-rajkot/" class="blog-card" style="text-decoration:none;">
            <div class="blog-card-img"><img src="/Images/blog/live/php-backend-training-rajkot.webp" alt="PHP and backend development training in Rajkot" loading="lazy" width="1200" height="630"></div>
            <div class="blog-card-body">
              <span class="blog-card-cat">Web Development</span>
              <h3>PHP &amp; Backend Development Training in Rajkot</h3>
              <p>A guide to PHP and backend development training in Rajkot: what to look for in a course, and how classroom-based training works at Codeksha.</p>
              <div class="blog-card-meta"><span>6 min read</span><span>Read more &rarr;</span></div>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <?php require __DIR__ . '/../inc/partials/site-footer.php'; ?>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const navLinks = document.getElementById('navLinks');
        const navOverlay = document.getElementById('navOverlay');
        if (hamburgerBtn && navLinks) {
          const toggleMenu = () => {
            const isActive = navLinks.classList.toggle('active');
            if (navOverlay) navOverlay.classList.toggle('active', isActive);
            const icon = hamburgerBtn.querySelector('i');
            if (icon) icon.className = isActive ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
          };
          hamburgerBtn.addEventListener('click', toggleMenu);
          if (navOverlay) navOverlay.addEventListener('click', toggleMenu);
          navLinks.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
            if (navLinks.classList.contains('active')) toggleMenu();
          }));
        }

        // Expand / collapse all questions
        document.querySelectorAll('[data-qa-toggle]').forEach(btn => {
          btn.addEventListener('click', () => {
            const open = btn.getAttribute('data-qa-toggle') === 'open';
            document.querySelectorAll('details.qa').forEach(d => { d.open = open; });
          });
        });
        // Open a question when it is linked to directly (#q12)
        if (location.hash && /^#q\d+$/.test(location.hash)) {
          const t = document.querySelector(location.hash);
          if (t && t.tagName === 'DETAILS') { t.open = true; t.scrollIntoView(); }
        }

        // Table of contents scroll-spy
        const tocLinks = document.querySelectorAll('.toc-list a');
        const tocTargets = Array.from(tocLinks).map(a => document.getElementById(a.getAttribute('href').slice(1))).filter(Boolean);
        if (tocTargets.length && 'IntersectionObserver' in window) {
          const spy = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
              const link = document.querySelector('.toc-list a[href="#' + entry.target.id + '"]');
              if (!link) return;
              if (entry.isIntersecting) {
                tocLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
              }
            });
          }, { rootMargin: '-15% 0px -70% 0px' });
          tocTargets.forEach(t => spy.observe(t));
        }
      });
    </script>
  </body>
</html>
