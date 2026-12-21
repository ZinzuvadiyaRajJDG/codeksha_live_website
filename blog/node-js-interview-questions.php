<?php @include __DIR__ . '/../inc/tracker.php'; /* analytics */ ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Node.js Interview Questions and Answers for Freshers (2026)</title>
    <meta name="description" content="49 Node.js interview questions and answers with code: event loop, async, modules, streams, Express, REST APIs, security and coding tasks, for freshers." />
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <link rel="canonical" href="https://codeksha.com/blog/node-js-interview-questions/" />

    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Codeksha" />
    <meta property="og:title" content="Node.js Interview Questions and Answers for Freshers (2026)" />
    <meta property="og:description" content="49 Node.js interview questions and answers with code: event loop, async, modules, streams, Express, REST APIs, security and coding tasks, for freshers." />
    <meta property="og:url" content="https://codeksha.com/blog/node-js-interview-questions/" />
    <meta property="og:image" content="https://codeksha.com/Images/blog/live/node-js-interview-questions.webp" />
    <meta property="og:locale" content="en_IN" />
    <meta property="article:published_time" content="2026-12-25" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Node.js Interview Questions and Answers for Freshers (2026)" />
    <meta name="twitter:description" content="49 Node.js interview questions and answers with code: event loop, async, modules, streams, Express, REST APIs, security and coding tasks, for freshers." />
    <meta name="twitter:image" content="https://codeksha.com/Images/blog/live/node-js-interview-questions.webp" />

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
      "name": "Node.js Interview Questions",
      "item": "https://codeksha.com/blog/node-js-interview-questions/"
    }
  ]
}
    </script>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "Node.js Interview Questions and Answers (2026)",
  "description": "49 Node.js interview questions and answers with code: event loop, async, modules, streams, Express, REST APIs, security and coding tasks, for freshers.",
  "image": "https://codeksha.com/Images/blog/live/node-js-interview-questions.webp",
  "datePublished": "2026-12-25",
  "dateModified": "2026-12-25",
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
  "mainEntityOfPage": "https://codeksha.com/blog/node-js-interview-questions/",
  "inLanguage": "en-IN",
  "keywords": "node js interview questions, node js interview questions for freshers, node js interview questions and answers, express js interview questions, event loop interview questions"
}
    </script>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What are the most asked Node.js interview questions for freshers?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "What Node.js is, why it is single-threaded yet non-blocking, the event loop, callbacks versus promises and async/await, require versus import, middleware in Express, REST methods, and how to secure an API. All are covered above."
      }
    },
    {
      "@type": "Question",
      "name": "Is Node.js frontend or backend?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Node.js is a back-end runtime: it runs JavaScript on the server. Front-end tooling such as build tools and bundlers also runs on Node.js, but the code you ship to the browser is not Node.js."
      }
    },
    {
      "@type": "Question",
      "name": "Should I learn Node.js or PHP first?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Either is a valid start. If you already know JavaScript, Node.js lets you use one language on both sides. PHP with Laravel is common in agency and freelance work in India. Pick one, build projects, and learn the other later."
      }
    },
    {
      "@type": "Question",
      "name": "How long does it take to learn Node.js?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "If you know JavaScript well, the basics of Node.js and Express take a few weeks of regular practice. A job-ready level with databases, authentication and deployment usually takes a few months of building projects."
      }
    },
    {
      "@type": "Question",
      "name": "Do I need to know Express for a Node.js interview?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes for most junior back-end roles. Express is still the most common framework, and understanding middleware and routing carries over to Fastify, NestJS and other frameworks."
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
        <h1>Node.js Interview Questions and Answers (2026)</h1>
        <div class="post-meta">
          <span><i class="fa-regular fa-calendar"></i> December 25, 2026</span>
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
            <div class="post-feature-img"><img src="/Images/blog/live/node-js-interview-questions.webp" alt="Node.js interview questions and answers on the event loop, Express and async code" width="1200" height="630" fetchpriority="high"></div>

            <details class="post-toc-mobile">
              <summary>In this guide</summary>
              <ul><li><a href="#basics">Node.js basics</a></li><li><a href="#async">Event loop and asynchronous code</a></li><li><a href="#modules">Core modules, streams and files</a></li><li><a href="#express">Express, middleware and REST APIs</a></li><li><a href="#security">Security, performance and tooling</a></li><li><a href="#coding">Coding questions</a></li><li><a href="#how-to-prepare">How to prepare</a></li><li><a href="#faq">FAQs</a></li></ul>
            </details>

<p>Node.js interviews rarely stop at "what is Node.js". Interviewers want to know whether you understand the <strong>event loop</strong>, can write clean asynchronous code, and can build and secure a small API with Express. This guide has <strong>49 Node.js interview questions and answers</strong> covering basics, asynchronous code, modules and streams, Express and REST APIs, security and performance, plus coding tasks.</p>
<p>Open one question at a time to test yourself, or expand everything to revise in one go. Node.js is much easier once your JavaScript is solid, so pair this with our <a href="/blog/javascript-interview-questions/">JavaScript interview questions</a> and the <a href="/blog/mongodb-interview-questions/">MongoDB interview questions</a>, since most back-end rounds include a database.</p>

<div class="stat-grid">
  <div class="stat-card"><strong>49</strong><span>questions with answers</span></div>
  <div class="stat-card"><strong>6</strong><span>groups: basics, async, modules, Express and APIs, security, coding</span></div>
  <div class="stat-card"><strong>Code</strong><span>short snippets you can run with node</span></div>
</div>

<div class="post-takeaways">
  <p class="post-takeaways-title"><i class="fa-solid fa-bolt"></i> Before you start</p>
  <ul class="learn-checklist">
    <li><i class="fa-solid fa-circle-check"></i> <span>The event loop, callbacks versus promises, and why Node.js is single-threaded yet handles many requests are asked in almost every round.</span></li>
    <li><i class="fa-solid fa-circle-check"></i> <span>Be ready to write a small Express API with a route, middleware and error handling from memory.</span></li>
    <li><i class="fa-solid fa-circle-check"></i> <span>Say what blocks the event loop and how you would avoid it. It shows you understand how Node.js really works.</span></li>
  </ul>
</div>
<p><button type="button" class="link-btn" data-qa-toggle="open">Expand all</button> &nbsp; <button type="button" class="link-btn" data-qa-toggle="close">Collapse all</button></p>
<h2 id="basics" class="qa-group-head">Node.js basics <span class="qa-count">10 questions</span></h2>

<details class="qa" id="q1" open><summary><span class="qa-n">1</span><span class="qa-q">What is Node.js?</span></summary><div class="qa-a"><p>Node.js is an open-source JavaScript runtime built on Chrome's V8 engine. It lets you run JavaScript outside the browser, mostly to build servers, APIs, command-line tools and real-time apps.</p></div></details>
<details class="qa" id="q2"><summary><span class="qa-n">2</span><span class="qa-q">Is Node.js a language, a framework or a library?</span></summary><div class="qa-a"><p>None of them. It is a <strong>runtime environment</strong>. The language is JavaScript, and frameworks such as Express, NestJS and Fastify are built on top of it.</p></div></details>
<details class="qa" id="q3"><summary><span class="qa-n">3</span><span class="qa-q">Why is Node.js called single-threaded, and how does it still handle many requests?</span></summary><div class="qa-a"><p>Your JavaScript code runs on one main thread, but Node.js hands slow work such as file access, DNS and network calls to the operating system or to a thread pool (libuv) and continues. When the work finishes, a callback is queued. This non-blocking, event-driven model lets one thread serve thousands of connections, as long as you do not block it with heavy CPU work.</p></div></details>
<details class="qa" id="q4"><summary><span class="qa-n">4</span><span class="qa-q">What is the difference between Node.js and the browser's JavaScript?</span></summary><div class="qa-a"><p>Both run JavaScript on V8, but the browser provides <code>window</code>, the DOM and <code>fetch</code>, while Node.js provides modules such as <code>fs</code>, <code>http</code> and <code>path</code>, plus <code>process</code>. Node.js has no DOM.</p></div></details>
<details class="qa" id="q5"><summary><span class="qa-n">5</span><span class="qa-q">What is npm and what is package.json?</span></summary><div class="qa-a"><p>npm is the default package manager for Node.js. <code>package.json</code> describes your project: its name, scripts, and the dependencies it needs. <code>package-lock.json</code> records the exact installed versions so every machine gets the same tree.</p></div></details>
<details class="qa" id="q6"><summary><span class="qa-n">6</span><span class="qa-q">What is the difference between dependencies and devDependencies?</span></summary><div class="qa-a"><p><code>dependencies</code> are needed when the app runs in production. <code>devDependencies</code> are only needed during development, such as test runners, linters and build tools. <code>npm install --omit=dev</code> skips them on a server.</p></div></details>
<details class="qa" id="q7"><summary><span class="qa-n">7</span><span class="qa-q">What does <code>npm install</code> do versus <code>npm ci</code>?</span></summary><div class="qa-a"><p><code>npm install</code> can update <code>package-lock.json</code> and resolves versions from <code>package.json</code>. <code>npm ci</code> installs exactly what the lock file says, deletes <code>node_modules</code> first and fails if they disagree, so it is the right choice for CI and deployments.</p></div></details>
<details class="qa" id="q8"><summary><span class="qa-n">8</span><span class="qa-q">What is the difference between CommonJS and ES modules?</span></summary><div class="qa-a"><p>CommonJS uses <code>require()</code> and <code>module.exports</code> and loads modules synchronously. ES modules use <code>import</code> and <code>export</code>, are the JavaScript standard, and are enabled with <code>"type": "module"</code> in <code>package.json</code> or the <code>.mjs</code> extension.</p><pre><code>// CommonJS
const fs = require('fs');
module.exports = { add };</code></pre><p>// ES module
import fs from 'node:fs';
export { add };
```</p></div></details>
<details class="qa" id="q9"><summary><span class="qa-n">9</span><span class="qa-q">What is the <code>process</code> object?</span></summary><div class="qa-a"><p>A global object with information about the running process: <code>process.argv</code> (command-line arguments), <code>process.env</code> (environment variables), <code>process.cwd()</code>, <code>process.exit()</code> and events such as <code>exit</code> and <code>uncaughtException</code>.</p></div></details>
<details class="qa" id="q10"><summary><span class="qa-n">10</span><span class="qa-q">How do you use environment variables and why?</span></summary><div class="qa-a"><p>Read them from <code>process.env</code>, for example <code>process.env.PORT</code>. They keep secrets such as database passwords and API keys out of the source code and let the same code run in development and production. Load a local <code>.env</code> file with the <code>dotenv</code> package or Node's <code>--env-file</code> flag, and never commit it to Git.</p></div></details>
<h2 id="async" class="qa-group-head">Event loop and asynchronous code <span class="qa-count">12 questions</span></h2>

<details class="qa" id="q11"><summary><span class="qa-n">11</span><span class="qa-q">What is the event loop?</span></summary><div class="qa-a"><p>The event loop is the mechanism that lets Node.js do non-blocking work. It keeps checking whether there are finished operations or timers with callbacks to run, and runs them one by one on the main thread when the call stack is empty.</p></div></details>
<details class="qa" id="q12"><summary><span class="qa-n">12</span><span class="qa-q">What are the phases of the event loop?</span></summary><div class="qa-a"><p>In order: <strong>timers</strong> (<code>setTimeout</code>, <code>setInterval</code>), <strong>pending callbacks</strong>, <strong>idle/prepare</strong>, <strong>poll</strong> (new I/O events), <strong>check</strong> (<code>setImmediate</code>) and <strong>close callbacks</strong>. Between phases Node.js runs the microtask queues: <code>process.nextTick</code> first, then resolved promises.</p></div></details>
<details class="qa" id="q13"><summary><span class="qa-n">13</span><span class="qa-q">What is the difference between <code>process.nextTick()</code>, <code>setImmediate()</code> and <code>setTimeout(fn, 0)</code>?</span></summary><div class="qa-a"><p><code>process.nextTick</code> runs right after the current operation, before the event loop continues, so overusing it can starve I/O. <code>setImmediate</code> runs in the check phase after the poll phase. <code>setTimeout(fn, 0)</code> runs in the timers phase after at least the minimum delay. Inside an I/O callback, <code>setImmediate</code> always fires before <code>setTimeout</code>; from the main module the order can vary.</p></div></details>
<details class="qa" id="q14"><summary><span class="qa-n">14</span><span class="qa-q">What is the output of this code, and why?</span></summary><div class="qa-a"><pre><code>console.log('A');
setTimeout(() =&gt; console.log('B'), 0);
Promise.resolve().then(() =&gt; console.log('C'));
process.nextTick(() =&gt; console.log('D'));
console.log('E');</code></pre><p>The output is <code>A E D C B</code>. The synchronous logs run first (A, E). Then the <code>nextTick</code> queue (D), then promise microtasks (C), and finally the timer (B).</p></div></details>
<details class="qa" id="q15"><summary><span class="qa-n">15</span><span class="qa-q">What is a callback and what is callback hell?</span></summary><div class="qa-a"><p>A callback is a function passed to another function to run when work finishes. Deeply nested callbacks for dependent steps become hard to read and handle errors in, which is called callback hell. Promises and <code>async/await</code> fix this.</p></div></details>
<details class="qa" id="q16"><summary><span class="qa-n">16</span><span class="qa-q">What is a Promise, and what are its states?</span></summary><div class="qa-a"><p>A Promise represents a value that will be available later. It is <strong>pending</strong>, then either <strong>fulfilled</strong> with a value or <strong>rejected</strong> with an error. You consume it with <code>.then()</code>, <code>.catch()</code> and <code>.finally()</code>, or with <code>await</code>.</p></div></details>
<details class="qa" id="q17"><summary><span class="qa-n">17</span><span class="qa-q">How does <code>async/await</code> work, and how do you handle errors?</span></summary><div class="qa-a"><p>An <code>async</code> function always returns a Promise, and <code>await</code> pauses that function (not the whole process) until a Promise settles. Wrap awaits in <code>try/catch</code>.</p><pre><code>async function getUser(id) {
  try {
    const res = await fetch(`https://api.example.com/users/${id}`);
    if (!res.ok) throw new Error('Request failed: ' + res.status);
    return await res.json();
  } catch (err) {
    console.error(err.message);
    throw err;
  }
}</code></pre></div></details>
<details class="qa" id="q18"><summary><span class="qa-n">18</span><span class="qa-q">What is the difference between <code>Promise.all</code>, <code>allSettled</code>, <code>race</code> and <code>any</code>?</span></summary><div class="qa-a"><ul><li><code>Promise.all</code>: resolves with all results, or rejects as soon as one fails.</li><li><code>Promise.allSettled</code>: waits for all and reports each result or error, never rejects.</li><li><code>Promise.race</code>: settles with the first promise to settle, success or failure.</li><li><code>Promise.any</code>: resolves with the first success, and rejects only if all fail.</li></ul></div></details>
<details class="qa" id="q19"><summary><span class="qa-n">19</span><span class="qa-q">How do you run independent async tasks in parallel instead of one after another?</span></summary><div class="qa-a"><p>Start them all first and then await them together.</p><pre><code>// slow: one after another
const a = await getA();
const b = await getB();</code></pre><p>// faster: in parallel
const [a2, b2] = await Promise.all([getA(), getB()]);
```</p></div></details>
<details class="qa" id="q20"><summary><span class="qa-n">20</span><span class="qa-q">What blocks the event loop, and how do you avoid it?</span></summary><div class="qa-a"><p>Long synchronous work: big loops, heavy JSON parsing, <code>fs.readFileSync</code> in a request handler, image processing or hashing. While it runs, no other request is served. Use asynchronous APIs, split work into chunks, move CPU-heavy tasks to <strong>worker threads</strong> or a separate service or queue.</p></div></details>
<details class="qa" id="q21"><summary><span class="qa-n">21</span><span class="qa-q">What are worker threads, and how do they differ from the cluster module?</span></summary><div class="qa-a"><p><code>worker_threads</code> run JavaScript in separate threads inside one process, useful for CPU-heavy tasks and able to share memory. The <code>cluster</code> module starts several Node.js <strong>processes</strong> that share one server port, which uses all CPU cores for handling requests.</p></div></details>
<details class="qa" id="q22"><summary><span class="qa-n">22</span><span class="qa-q">What is an unhandled promise rejection?</span></summary><div class="qa-a"><p>A rejected Promise that has no <code>.catch()</code> or <code>try/catch</code>. In modern Node.js versions it crashes the process by default. Always handle rejections, and add a <code>process.on('unhandledRejection')</code> handler only to log and shut down cleanly.</p></div></details>
<h2 id="modules" class="qa-group-head">Core modules, streams and files <span class="qa-count">8 questions</span></h2>

<details class="qa" id="q23"><summary><span class="qa-n">23</span><span class="qa-q">Name some important built-in Node.js modules.</span></summary><div class="qa-a"><p><code>fs</code> (files), <code>path</code>, <code>http</code> and <code>https</code>, <code>os</code>, <code>events</code>, <code>stream</code>, <code>crypto</code>, <code>url</code>, <code>util</code>, <code>zlib</code>, <code>child_process</code> and <code>worker_threads</code>.</p></div></details>
<details class="qa" id="q24"><summary><span class="qa-n">24</span><span class="qa-q">What is the difference between <code>fs.readFile</code> and <code>fs.readFileSync</code>?</span></summary><div class="qa-a"><p><code>readFile</code> is asynchronous and does not block the event loop. <code>readFileSync</code> blocks everything until it finishes. Use the synchronous version only at startup, for example to read a config file, never inside request handling. The promise version is <code>fs.promises.readFile</code>.</p></div></details>
<details class="qa" id="q25"><summary><span class="qa-n">25</span><span class="qa-q">What is <code>EventEmitter</code>?</span></summary><div class="qa-a"><p>A class in the <code>events</code> module for the publish-subscribe pattern. Objects emit named events and other code listens to them.</p><pre><code>const EventEmitter = require('events');
const bus = new EventEmitter();
bus.on('order', (id) =&gt; console.log('Order received', id));
bus.emit('order', 101);</code></pre></div></details>
<details class="qa" id="q26"><summary><span class="qa-n">26</span><span class="qa-q">What are streams, and why use them?</span></summary><div class="qa-a"><p>Streams process data in small chunks instead of loading it all into memory. Types are readable, writable, duplex and transform. They suit large files, uploads and downloads because memory use stays low and data starts flowing sooner.</p></div></details>
<details class="qa" id="q27"><summary><span class="qa-n">27</span><span class="qa-q">How do you copy a large file efficiently?</span></summary><div class="qa-a"><p>Pipe a readable stream into a writable one, preferably with <code>pipeline</code>, which handles errors and cleanup.</p><pre><code>const { pipeline } = require('stream/promises');
const fs = require('fs');
await pipeline(
  fs.createReadStream('big.mp4'),
  fs.createWriteStream('copy.mp4')
);</code></pre></div></details>
<details class="qa" id="q28"><summary><span class="qa-n">28</span><span class="qa-q">What is a Buffer?</span></summary><div class="qa-a"><p>A fixed-size chunk of raw binary data outside the V8 heap. Node.js uses it when working with files, network packets and streams, for example <code>Buffer.from('hello', 'utf8')</code>.</p></div></details>
<details class="qa" id="q29"><summary><span class="qa-n">29</span><span class="qa-q">What does <code>__dirname</code> give you, and what replaces it in ES modules?</span></summary><div class="qa-a"><p>In CommonJS, <code>__dirname</code> is the folder of the current file. In ES modules it does not exist, so use <code>import.meta.dirname</code> in recent versions, or <code>path.dirname(fileURLToPath(import.meta.url))</code>.</p></div></details>
<details class="qa" id="q30"><summary><span class="qa-n">30</span><span class="qa-q">What is the <code>path</code> module for?</span></summary><div class="qa-a"><p>It builds and reads file paths in a way that works on every operating system, for example <code>path.join(__dirname, 'uploads', 'a.png')</code>. Never join paths by hand with <code>/</code> or <code>\</code>.</p></div></details>
<h2 id="express" class="qa-group-head">Express, middleware and REST APIs <span class="qa-count">9 questions</span></h2>

<details class="qa" id="q31"><summary><span class="qa-n">31</span><span class="qa-q">What is Express.js?</span></summary><div class="qa-a"><p>A minimal web framework for Node.js that adds routing, middleware and helpers on top of the built-in <code>http</code> module, so you write less boilerplate to build websites and APIs.</p></div></details>
<details class="qa" id="q32"><summary><span class="qa-n">32</span><span class="qa-q">Write a minimal Express server with one route.</span></summary><div class="qa-a"><pre><code>const express = require('express');
const app = express();</code></pre><p>app.use(express.json());</p><p>app.get('/api/health', (req, res) =&gt; {
  res.json({ status: 'ok' });
});</p><p>app.listen(3000, () =&gt; console.log('Listening on 3000'));
```</p></div></details>
<details class="qa" id="q33"><summary><span class="qa-n">33</span><span class="qa-q">What is middleware in Express?</span></summary><div class="qa-a"><p>A function with <code>(req, res, next)</code> that runs between the request and the final handler. It can read or change the request and response, end the request, or call <code>next()</code> to pass control on. Logging, authentication, body parsing and CORS are common middleware. Order matters: they run in the order you register them.</p></div></details>
<details class="qa" id="q34"><summary><span class="qa-n">34</span><span class="qa-q">How do you handle errors in Express?</span></summary><div class="qa-a"><p>Define an error-handling middleware with four arguments at the end, after all routes. In Express 5, rejected promises from async handlers are passed to it automatically. In Express 4, wrap async handlers or call <code>next(err)</code>.</p><pre><code>app.use((err, req, res, next) =&gt; {
  console.error(err);
  res.status(err.status || 500).json({ error: 'Something went wrong' });
});</code></pre></div></details>
<details class="qa" id="q35"><summary><span class="qa-n">35</span><span class="qa-q">What is the difference between <code>req.params</code>, <code>req.query</code> and <code>req.body</code>?</span></summary><div class="qa-a"><p><code>req.params</code> holds route parameters (<code>/users/:id</code>), <code>req.query</code> holds the query string (<code>?page=2</code>), and <code>req.body</code> holds the parsed request body, which needs <code>express.json()</code> or a similar parser.</p></div></details>
<details class="qa" id="q36"><summary><span class="qa-n">36</span><span class="qa-q">What is REST, and which HTTP methods and status codes should you know?</span></summary><div class="qa-a"><p>REST is an architecture style that models data as resources with URLs and uses HTTP methods on them: GET (read), POST (create), PUT or PATCH (update), DELETE (remove). Common status codes: 200 OK, 201 Created, 204 No Content, 400 Bad Request, 401 Unauthorized, 403 Forbidden, 404 Not Found, 409 Conflict, 422 Unprocessable Entity, 500 Server Error.</p></div></details>
<details class="qa" id="q37"><summary><span class="qa-n">37</span><span class="qa-q">What is the difference between PUT and PATCH?</span></summary><div class="qa-a"><p>PUT replaces the whole resource with the data you send. PATCH changes only the fields you send. PUT is idempotent: repeating the same request leaves the same result.</p></div></details>
<details class="qa" id="q38"><summary><span class="qa-n">38</span><span class="qa-q">How do you connect Node.js to a database?</span></summary><div class="qa-a"><p>Install a driver or an ORM/ODM: for MongoDB use the official driver or Mongoose, for MySQL use <code>mysql2</code> or Sequelize, for PostgreSQL use <code>pg</code> or Prisma. Keep one shared connection pool, load credentials from environment variables, and use parameterised queries.</p></div></details>
<details class="qa" id="q39"><summary><span class="qa-n">39</span><span class="qa-q">How do you structure a Node.js API project?</span></summary><div class="qa-a"><p>Separate concerns: <strong>routes</strong> (URLs), <strong>controllers</strong> (request and response), <strong>services</strong> (business logic), <strong>models</strong> (data access) and <strong>middleware</strong>. Keep configuration in one place and avoid putting database code inside route handlers.</p></div></details>
<h2 id="security" class="qa-group-head">Security, performance and tooling <span class="qa-count">6 questions</span></h2>

<details class="qa" id="q40"><summary><span class="qa-n">40</span><span class="qa-q">How do you secure a Node.js application?</span></summary><div class="qa-a"><ul><li>Validate and sanitise all input (for example with Zod or Joi).</li><li>Use parameterised queries to prevent SQL and NoSQL injection.</li><li>Add security headers with <code>helmet</code>, configure CORS carefully and rate-limit login routes.</li><li>Hash passwords with bcrypt or argon2, never store them in plain text.</li><li>Keep secrets in environment variables and run <code>npm audit</code> regularly.</li><li>Never trust the client, and do not leak stack traces in production responses.</li></ul></div></details>
<details class="qa" id="q41"><summary><span class="qa-n">41</span><span class="qa-q">How does JWT authentication work?</span></summary><div class="qa-a"><p>After login the server signs a JSON Web Token containing the user id and an expiry, and sends it to the client. The client sends it back in the <code>Authorization: Bearer &lt;token&gt;</code> header, and middleware verifies the signature before allowing access. Keep tokens short-lived, and never put secrets in the payload because it is only encoded, not encrypted.</p></div></details>
<details class="qa" id="q42"><summary><span class="qa-n">42</span><span class="qa-q">What is CORS and how do you enable it?</span></summary><div class="qa-a"><p>Cross-Origin Resource Sharing is a browser rule that blocks a page from calling an API on another origin unless the API allows it with response headers. In Express use the <code>cors</code> package and allow only the origins you trust.</p></div></details>
<details class="qa" id="q43"><summary><span class="qa-n">43</span><span class="qa-q">How do you improve the performance of a Node.js app?</span></summary><div class="qa-a"><p>Use async I/O, cache frequent results (in memory or Redis), compress responses, use database indexes and pagination, stream large data, run several processes with a process manager or cluster, and profile with tools such as <code>--inspect</code> or clinic.js before optimising.</p></div></details>
<details class="qa" id="q44"><summary><span class="qa-n">44</span><span class="qa-q">What is PM2 and why use it?</span></summary><div class="qa-a"><p>A process manager for Node.js. It restarts the app if it crashes, runs it in cluster mode across CPU cores, keeps logs and starts it again after a server reboot.</p></div></details>
<details class="qa" id="q45"><summary><span class="qa-n">45</span><span class="qa-q">What is the difference between <code>npm</code>, <code>npx</code> and <code>nvm</code>?</span></summary><div class="qa-a"><p><code>npm</code> installs packages, <code>npx</code> runs a package's command without installing it globally, and <code>nvm</code> (Node Version Manager) installs and switches between Node.js versions.</p></div></details>
<h2 id="coding" class="qa-group-head">Coding questions <span class="qa-count">4 questions</span></h2>

<p>Interviewers often ask you to write small snippets live. Practise these by hand.</p>
<details class="qa" id="q46"><summary><span class="qa-n">46</span><span class="qa-q">Write a simple HTTP server without Express.</span></summary><div class="qa-a"><pre><code>const http = require('http');</code></pre><p>const server = http.createServer((req, res) =&gt; {
  if (req.url === '/') {
    res.writeHead(200, { 'Content-Type': 'text/plain' });
    return res.end('Hello from Node.js');
  }
  res.writeHead(404);
  res.end('Not found');
});</p><p>server.listen(3000);
```</p></div></details>
<details class="qa" id="q47"><summary><span class="qa-n">47</span><span class="qa-q">Write a CRUD route set for a <code>tasks</code> resource.</span></summary><div class="qa-a"><pre><code>const tasks = [];
app.get('/tasks', (req, res) =&gt; res.json(tasks));
app.post('/tasks', (req, res) =&gt; {
  const task = { id: Date.now(), title: req.body.title };
  tasks.push(task);
  res.status(201).json(task);
});
app.put('/tasks/:id', (req, res) =&gt; {
  const t = tasks.find(x =&gt; x.id === Number(req.params.id));
  if (!t) return res.status(404).json({ error: 'Not found' });
  t.title = req.body.title;
  res.json(t);
});
app.delete('/tasks/:id', (req, res) =&gt; {
  const i = tasks.findIndex(x =&gt; x.id === Number(req.params.id));
  if (i &lt; 0) return res.status(404).json({ error: 'Not found' });
  tasks.splice(i, 1);
  res.status(204).end();
});</code></pre></div></details>
<details class="qa" id="q48"><summary><span class="qa-n">48</span><span class="qa-q">Write an Express middleware that logs the method, URL and time taken.</span></summary><div class="qa-a"><pre><code>function logger(req, res, next) {
  const start = Date.now();
  res.on('finish', () =&gt; {
    console.log(`${req.method} ${req.originalUrl} ${res.statusCode} ${Date.now() - start}ms`);
  });
  next();
}
app.use(logger);</code></pre></div></details>
<details class="qa" id="q49"><summary><span class="qa-n">49</span><span class="qa-q">Read a file and count the words in it using async code.</span></summary><div class="qa-a"><pre><code>const fs = require('fs/promises');</code></pre><p>async function countWords(file) {
  const text = await fs.readFile(file, 'utf8');
  return text.split(/\s+/).filter(Boolean).length;
}</p><p>countWords('notes.txt').then(console.log);
```</p></div></details>

<h2 id="how-to-prepare">How to Prepare for a Node.js Interview</h2>
<ol class="post-steps">
  <li><strong>Build one small REST API end to end.</strong> A to-do or notes API with Express, a database, validation and error handling covers most interview topics in one project.</li>
  <li><strong>Draw the event loop yourself.</strong> If you can explain the phases and the order of <code>nextTick</code>, promises and timers on paper, you will handle the trickiest questions.</li>
  <li><strong>Read your own errors.</strong> Cause a rejected promise, a blocked event loop and a missing environment variable on purpose, and see how Node.js reports each.</li>
  <li><strong>Know one database well.</strong> Revise our <a href="/blog/mongodb-interview-questions/">MongoDB interview questions</a> or practise MySQL queries, since back-end rounds always include data access.</li>
  <li><strong>Use the official docs.</strong> The <a href="https://nodejs.org/docs/latest/api/" target="_blank" rel="noopener">Node.js documentation</a> is the most reliable reference for any module or API.</li>
</ol>

<div class="post-callout">Learning Node.js in Rajkot? Codeksha's <a href="/course/backend-development/">Backend Development course</a> covers PHP, MySQL and a framework track where you pick Laravel, CodeIgniter or Node.js, with REST APIs and security, through live classroom training. The <a href="/course/full-stack-web-development/">Full Stack Web Development course</a> adds the front end. See a class first with a <a href="/book-demo/#course=backend-development">free demo</a>.</div>

<h2 id="faq">Frequently Asked Questions</h2>
<h3>What are the most asked Node.js interview questions for freshers?</h3>
<p>What Node.js is, why it is single-threaded yet non-blocking, the event loop, callbacks versus promises and async/await, <code>require</code> versus <code>import</code>, middleware in Express, REST methods, and how to secure an API. All are covered above.</p>
<h3>Is Node.js frontend or backend?</h3>
<p>Node.js is a back-end runtime: it runs JavaScript on the server. Front-end tooling such as build tools and bundlers also runs on Node.js, but the code you ship to the browser is not Node.js.</p>
<h3>Should I learn Node.js or PHP first?</h3>
<p>Either is a valid start. If you already know JavaScript, Node.js lets you use one language on both sides. PHP with Laravel is common in agency and freelance work in India. Pick one, build projects, and learn the other later.</p>
<h3>How long does it take to learn Node.js?</h3>
<p>If you know JavaScript well, the basics of Node.js and Express take a few weeks of regular practice. A job-ready level with databases, authentication and deployment usually takes a few months of building projects.</p>
<h3>Do I need to know Express for a Node.js interview?</h3>
<p>Yes for most junior back-end roles. Express is still the most common framework, and understanding middleware and routing carries over to Fastify, NestJS and other frameworks.</p>

            <div class="post-cta-box">
              <h3>Want to Learn Node.js and Backend Development With a Mentor?</h3>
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
              <?php $lf_course = 'Backend Development'; $lf_id = 'lfnodeint'; $lf_title = 'Get Syllabus, Fees &amp; a Free Demo'; $lf_sub = 'Tell us your number and a Codeksha counsellor will call you back about the Backend Development course in Rajkot.'; require __DIR__ . '/../inc/partials/lead-form.php'; ?>
            </div>

            <div class="post-tags">
            <span class="post-tag">Node.js</span>
            <span class="post-tag">Interview Questions</span>
            <span class="post-tag">Express</span>
            <span class="post-tag">JavaScript</span>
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
                <li><a href="#basics">Node.js basics</a></li>
                <li><a href="#async">Event loop and asynchronous code</a></li>
                <li><a href="#modules">Core modules, streams and files</a></li>
                <li><a href="#express">Express, middleware and REST APIs</a></li>
                <li><a href="#security">Security, performance and tooling</a></li>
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
          <a href="/blog/laravel-interview-questions/" class="blog-card" style="text-decoration:none;">
            <div class="blog-card-img"><img src="/Images/blog/live/laravel-interview-questions.webp" alt="Laravel interview questions on routing, Eloquent and security" loading="lazy" width="1200" height="630"></div>
            <div class="blog-card-body">
              <span class="blog-card-cat">Web Development</span>
              <h3>Laravel Interview Questions and Answers for Freshers (2026)</h3>
              <p>41 Laravel interview questions with code: routing, middleware, Eloquent, the N+1 problem, validation, security and queues.</p>
              <div class="blog-card-meta"><span>17 min read</span><span>Read more &rarr;</span></div>
            </div>
          </a>
          <a href="/blog/javascript-interview-questions/" class="blog-card" style="text-decoration:none;">
            <div class="blog-card-img"><img src="/Images/blog/live/javascript-interview-questions.webp" alt="JavaScript interview questions on closures, async and the DOM" loading="lazy" width="1200" height="630"></div>
            <div class="blog-card-body">
              <span class="blog-card-cat">Web Development</span>
              <h3>JavaScript Interview Questions and Answers for Freshers (2026)</h3>
              <p>60+ JavaScript interview questions with clear answers and code: basics, closures, async, DOM and tricky output questions for freshers.</p>
              <div class="blog-card-meta"><span>22 min read</span><span>Read more &rarr;</span></div>
            </div>
          </a>
          <a href="/blog/mongodb-interview-questions/" class="blog-card" style="text-decoration:none;">
            <div class="blog-card-img"><img src="/Images/blog/live/mongodb-interview-questions.webp" alt="MongoDB interview questions on CRUD, indexes and aggregation" loading="lazy" width="1200" height="630"></div>
            <div class="blog-card-body">
              <span class="blog-card-cat">Web Development</span>
              <h3>MongoDB Interview Questions and Answers for Freshers (2026)</h3>
              <p>25 MongoDB interview questions with clear answers: CRUD, indexes, aggregation, schema design, replication, sharding and transactions.</p>
              <div class="blog-card-meta"><span>10 min read</span><span>Read more &rarr;</span></div>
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
