@extends('templates.base::layouts.master')

@section('head')
<style>
    body.Office .navigation-holder,
    body.Office #footer-layout,
    body.Office .mw-powered-by { display: none !important; }
    .routine { color: #243044; background: #f7f8fb; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .routine h1, .routine h2, .routine h3, .routine p, .routine a, .routine li, .routine label, .routine button, .routine td, .routine th { font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .routine a { text-decoration: none; }
    .routine-header { background: #fff; position: sticky; top: 0; z-index: 5; border-bottom: 1px solid #eef1f6; }
    .routine-bar { max-width: 1080px; margin: 0 auto; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
    .routine-wordmark { color: #1d2433; font-weight: 700; font-size: 22px; }
    .routine-nav { display: flex; align-items: center; gap: 22px; list-style: none; margin: 0; padding: 0; }
    .routine-nav a { color: #1d2433; font-size: 15px; }
    .routine-nav a[aria-current="page"] { box-shadow: inset 0 -2px 0 #1d2433; padding-bottom: 4px; }
    .routine-green { display: inline-block; background: #2fbe6a; color: #fff; border: 0; border-radius: 999px; padding: 12px 22px; font-weight: 700; }
    .routine-green:hover { background: #249657; color: #fff; }
    .routine-blue { display: inline-block; background: #2f6bff; color: #fff; border: 0; border-radius: 999px; padding: 10px 18px; font-weight: 700; }
    .routine-hero { max-width: 1080px; margin: 0 auto; padding: 64px 20px 28px; display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 36px; align-items: center; }
    .routine-hero h1 { color: #2c2a6b; font-size: 48px; line-height: 1.1; margin: 0 0 16px; }
    .routine-hero p { color: #5c6b7a; margin: 0 0 22px; max-width: 460px; }
    .routine-hero img { width: 100%; height: 280px; object-fit: cover; border-radius: 8px; }
    .routine-features { max-width: 1080px; margin: 0 auto; padding: 28px 20px 12px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; text-align: center; }
    .routine-icon { width: 42px; height: 42px; margin: 0 auto 10px; color: #2f6bff; }
    .routine-features h3 { margin: 0 0 8px; font-size: 16px; color: #1d2433; }
    .routine-features p { margin: 0; color: #5c6b7a; font-size: 14px; line-height: 1.45; }
    .routine-dash { max-width: 1080px; margin: 0 auto; padding: 48px 20px; display: grid; grid-template-columns: 0.8fr 1.2fr; gap: 28px; align-items: center; }
    .routine-dash h2 { color: #2c2a6b; font-size: 40px; line-height: 1.1; margin: 0 0 12px; }
    .routine-dash p { color: #5c6b7a; }
    .routine-pills { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
    .routine-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; font-size: 14px; }
    .routine-table th, .routine-table td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #eef1f6; }
    .routine-table th { color: #5c6b7a; font-weight: 600; }
    .routine-table caption { text-align: left; font-weight: 700; padding: 12px; background: #fff; }
    .routine-auto { max-width: 1080px; margin: 0 auto; padding: 12px 20px 48px; display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; }
    .routine-auto img { width: 100%; max-width: 420px; }
    .routine-kicker { color: #2f6bff; margin: 0 0 6px; font-weight: 700; }
    .routine-auto h2 { color: #2c2a6b; margin: 0 0 10px; font-size: 36px; }
    .routine-price-wrap { background: #fff; padding: 56px 20px; text-align: center; }
    .routine-price-wrap h2 { color: #2c2a6b; font-size: 36px; margin: 0 0 8px; }
    .routine-plans { max-width: 980px; margin: 28px auto 0; display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; text-align: left; }
    .routine-plan { background: #fff; border: 1px solid #e6ebf2; border-radius: 12px; padding: 22px; }
    .routine-plan.is-pro { border: 2px dashed #2f6bff; }
    .routine-plan h3 { color: #2f6bff; margin: 0 0 8px; }
    .routine-plan .routine-amount { color: #1d2433; font-size: 32px; font-weight: 800; }
    .routine-plan ul { margin: 14px 0 18px; padding-left: 18px; color: #3d4b5c; }
    .routine-note { color: #5c6b7a; margin-top: 18px; }
    .routine-contact { max-width: 1080px; margin: 0 auto; padding: 56px 20px 24px; display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: center; }
    .routine-contact h2 { color: #2c2a6b; font-size: 36px; margin: 8px 0; }
    .routine-fields { max-width: 1080px; margin: 0 auto; padding: 0 20px 48px; display: grid; grid-template-columns: 1fr 1fr auto; gap: 12px; }
    .routine-fields input { border: 1px solid #d5dde6; border-radius: 999px; padding: 12px 16px; font: inherit; }
    .routine-footer { background: #fff; border-top: 1px solid #eef1f6; padding: 28px 20px; }
    .routine-footer-bar { max-width: 1080px; margin: 0 auto; display: flex; justify-content: space-between; gap: 16px; }
    .routine-footer ul { display: flex; gap: 14px; list-style: none; margin: 8px 0 0; padding: 0; }
    .routine-footer a { color: #1d2433; }
    .routine-copy { margin: 0; text-align: center; color: #6b7c88; padding: 12px; font-size: 13px; background: #f7f8fb; }
    @media (max-width: 800px) {
        .routine-bar, .routine-hero, .routine-features, .routine-dash, .routine-auto, .routine-plans, .routine-contact, .routine-fields, .routine-footer-bar { display: block; }
        .routine-hero h1, .routine-dash h2 { font-size: 34px; }
        .routine-features article, .routine-plan, .routine-fields input { margin-top: 12px; }
    }
</style>
@endsection

@section('content')
<div class="routine" id="top">
    <header class="routine-header">
        <div class="routine-bar">
            <a class="routine-wordmark" href="#top">Office Routine</a>
            <nav aria-label="Primary">
                <ul class="routine-nav">
                    <li><a href="#top" aria-current="page">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a class="routine-green" href="#pricing">Go Premium</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="routine-hero">
        <div>
            <h1>Everyone will clean the coffee machine.</h1>
            <p>Ease the office chores and create a collaboration culture. Our app will distribute the tasks among your team evenly and notify them when their turn comes.</p>
            <a class="routine-green" href="#pricing">Get Started for Free</a>
        </div>
        <img src="{{ template_asset('img/routine/kitchen.jpg') }}" alt="Cartoon of an office worker washing a mug in the kitchen">
    </section>

    <section class="routine-features" id="features">
        <article>
            <svg class="routine-icon" viewBox="0 0 48 48" aria-hidden="true"><path fill="currentColor" d="M24 4l3.2 10.2L38 16l-8.2 6.4L32.6 34 24 27.8 15.4 34l2.8-11.6L10 16l10.8-1.8z"/></svg>
            <h3>Automate Chores</h3>
            <p>Set it up once, and let things flow in the office.</p>
        </article>
        <article>
            <svg class="routine-icon" viewBox="0 0 48 48" aria-hidden="true"><path fill="currentColor" d="M10 16h18l-5-5 3-3 11 11-11 11-3-3 5-5H10v-6zm28 16H20l5 5-3 3L11 29l11-11 3 3-5 5h18v6z"/></svg>
            <h3>Exchange Tasks</h3>
            <p>Someone can not do it today, no problem, they can switch with another co-worker.</p>
        </article>
        <article>
            <svg class="routine-icon" viewBox="0 0 48 48" aria-hidden="true"><circle cx="16" cy="16" r="6" fill="currentColor"/><circle cx="32" cy="16" r="6" fill="currentColor"/><path fill="currentColor" d="M6 36c1-8 7-12 14-12h8c7 0 13 4 14 12v4H6v-4z"/></svg>
            <h3>Team Collaboration</h3>
            <p>Increase co-workers team-oriented skill on the fly.</p>
        </article>
        <article>
            <svg class="routine-icon" viewBox="0 0 48 48" aria-hidden="true"><path fill="currentColor" d="M24 6a12 12 0 00-12 12c0 8 12 22 12 22s12-14 12-22A12 12 0 0024 6zm0 16a4 4 0 110-8 4 4 0 010 8z"/></svg>
            <h3>On-Time Reminders</h3>
            <p>We make sure co-worker is being reminded on time.</p>
        </article>
    </section>

    <section class="routine-dash" id="dashboard">
        <div>
            <h2>Dashboard to manage everything</h2>
            <p>Office routine needs to be setup once, but if you want to intervente, we got you covered.</p>
            <div class="routine-pills">
                <a class="routine-blue" href="#dashboard">Your Tasks Managment</a>
                <a class="routine-blue" href="#dashboard">Calendars Managment</a>
            </div>
        </div>
        <table class="routine-table">
            <caption>Upcoming Tasks Assignments</caption>
            <thead>
                <tr>
                    <th>Assignee</th>
                    <th>Period</th>
                    <th>Due</th>
                    <th>Tasks</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Kitchen duty</td>
                    <td>Fortnight</td>
                    <td>10 hours</td>
                    <td>cleaning the coffee machine</td>
                </tr>
                <tr>
                    <td>Dish team</td>
                    <td>Week</td>
                    <td>10 hours</td>
                    <td>doing the dishwasher</td>
                </tr>
                <tr>
                    <td>Floor duty</td>
                    <td>Day</td>
                    <td>10 hours</td>
                    <td>cleaning the coffee machine</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="routine-auto">
        <img src="{{ template_asset('img/routine/robot.jpg') }}" alt="Blue block robot standing by a brick wall">
        <div>
            <p class="routine-kicker">Advice looking</p>
            <h2>Automated</h2>
            <p>Set up the app once and then let it make its magic.The app will take care of the reccuring tasks, assigning them, notify employees and sync the new employees automatically, you do not need to add them.</p>
            <a class="routine-blue" href="#pricing">View Our Pricing and Start Now</a>
        </div>
    </section>

    <section class="routine-price-wrap" id="pricing">
        <h2>Go Premium. Be Happy</h2>
        <p>Check our service for free and switch to a paid plan to have access to all the extras and new things.</p>
        <div class="routine-plans">
            <article class="routine-plan">
                <h3>Start Free</h3>
                <div class="routine-amount">Free</div>
                <ul>
                    <li>20 User Tasks</li>
                    <li>5 GB of Store</li>
                    <li>Theme Customization</li>
                    <li>Free Email Support</li>
                    <li>Security Suite</li>
                </ul>
                <a class="routine-blue" href="#contact">Get Started</a>
            </article>
            <article class="routine-plan is-pro">
                <h3>Switch to Pro</h3>
                <div class="routine-amount">$39<span style="font-size:16px;font-weight:600;">/monthly</span></div>
                <ul>
                    <li>Unlimited Tasks</li>
                    <li>10 GB of Store</li>
                    <li>Theme Customization</li>
                    <li>Free Email Support</li>
                    <li>Security Suite</li>
                </ul>
                <a class="routine-blue" href="#contact">Go Pro</a>
            </article>
            <article class="routine-plan">
                <h3>Popular</h3>
                <div class="routine-amount">$19<span style="font-size:16px;font-weight:600;">/monthly</span></div>
                <ul>
                    <li>Unlimited Tasks</li>
                    <li>10 GB of Store</li>
                    <li>Theme Customization</li>
                    <li>Free Email Support</li>
                    <li>Security Suite</li>
                </ul>
                <a class="routine-blue" href="#contact">Start Popular</a>
            </article>
        </div>
        <p class="routine-note"><strong>Note!</strong> Price may vary from location to location due to local taxation laws and other things.</p>
    </section>

    <section class="routine-contact" id="contact">
        <div>
            <p class="routine-kicker">Contact</p>
            <h2>Questions? Get in Touch.</h2>
            <p>We will be happy to answer your questions. Send us email and we will answer to your shortly.</p>
        </div>
        <img src="{{ template_asset('img/routine/team.jpg') }}" alt="Three coworkers around a blank board">
    </section>
    <form class="routine-fields" action="#contact" method="get">
        <label class="routine-sr">First Name<input name="name" placeholder="First Name"></label>
        <label class="routine-sr">Email<input type="email" name="email" placeholder="Email"></label>
        <button class="routine-blue" type="submit">Send Message</button>
    </form>

    <footer class="routine-footer">
        <div class="routine-footer-bar">
            <div>
                <strong>Office Routine</strong>
                <p>Office recurring tasks made simple.</p>
            </div>
            <ul>
                <li><a href="#top">Home</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </footer>
    <p class="routine-copy">© All Rights Reserved. Office Routine</p>
</div>
@endsection
