@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/solid/style.css">
<style>
    body.Office .navigation-holder,
    body.Office #footer-layout,
    body.Office .mw-powered-by { display: none !important; }
    .or { color: #111; background: #fff; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .or a { text-decoration: none; }
    .or-header { background: #fff; position: sticky; top: 0; z-index: 6; }
    .or-bar { min-height: 86px; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 10px 28px; position: relative; }
    .or a.or-word { color: rgb(0, 0, 0); font-size: 20px; font-weight: 400; white-space: nowrap; }
    .or-end { display: flex; align-items: center; gap: 8px; }
    .or-nav { display: flex; align-items: center; gap: 4px; list-style: none; margin: 0; padding: 0; }
    .or-nav a { color: #000; font-size: 16px; font-weight: 400; padding: 8px 16px; display: block; text-decoration: none; }
    .or-nav a.or-home { font-weight: 700; text-decoration: underline; }
    .or a.or-go { display: inline-flex; align-items: center; justify-content: center; box-sizing: border-box; min-width: 197px; height: 52px; padding: 0 22px; background: rgb(41, 167, 68); color: #fff; border-radius: 100px; font-size: 20px; white-space: nowrap; }
    .or-burger { display: none; width: 25px; height: 25px; padding: 0; border: 0; background: transparent; color: #000; align-items: center; justify-content: center; }
    .or-burger span, .or-burger span:before, .or-burger span:after { display: block; width: 22px; height: 2px; background: currentColor; position: relative; }
    .or-burger span:before, .or-burger span:after { content: ""; position: absolute; left: 0; }
    .or-burger span:before { top: -7px; }
    .or-burger span:after { top: 7px; }
    .or-hero { max-width: 1140px; margin: 0 auto; padding: 50px 20px; display: grid; grid-template-columns: minmax(0, 1fr) 388px; gap: 28px; align-items: center; }
    .or-hero video { width: 100%; max-width: 460px; height: auto; aspect-ratio: 16 / 9; background: #111; display: block; }
    .or-hero-copy { width: 388px; max-width: 388px; text-align: center; }
    .or-hero h1 { margin: 0 0 16px; width: 388px; max-width: 100%; font-size: 64px; font-weight: 700; color: rgb(43, 47, 98); line-height: 1.15; text-align: left; }
    .or-hero h1 span { color: rgb(43, 47, 98); }
    .or-hero p { margin: 0 0 22px; text-align: left; font-size: 16px; line-height: 1.5; }
    .or a.or-start { display: inline-flex; align-items: center; justify-content: center; background: #28a745; color: #fff; border-radius: 30px; font-size: 20px; padding: 0.9em 2em; }
    .or-features { max-width: 1140px; margin: 0 auto; padding: 40px 20px 20px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; text-align: center; }
    .or-ico { width: 80px; height: 80px; margin: 0 auto 18px; color: rgb(0, 123, 255); display: flex; align-items: center; justify-content: center; }
    .or-ico i { font-family: "icomoon-solid"; font-size: 80px; line-height: 1; font-style: normal; font-weight: 400; display: block; }
    .or-features h5 { margin: 0 auto 8px; max-width: 215px; font-size: 24px; font-weight: 700; color: rgb(43, 47, 98); }
    .or-features h5 span { color: rgb(43, 47, 98); font-weight: 700; }
    .or-features p { margin: 0; font-size: 16px; line-height: 1.45; }
    .or-split { max-width: 1140px; margin: 0 auto; padding: 40px 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; }
    .or-split img { width: 100%; height: auto; display: block; }
    .or-dash h2 { margin: 0 0 12px; font-size: 52px; font-weight: 700; color: rgb(0, 0, 0); line-height: 1.15; }
    .or-dash h2 span { color: #2b2f62; }
    .or-dash p, .or-auto p, .or-contact p { margin: 0 0 16px; font-size: 16px; line-height: 1.5; }
    .or-pills { display: flex; flex-direction: column; align-items: flex-start; gap: 16px; }
    .or a.or-blue { display: inline-flex; align-items: center; justify-content: center; min-height: 52px; padding: 0 28px; background: rgb(0, 123, 255); color: #fff; border-radius: 100px; font-size: 20px; }
    .or-kicker { margin: 0 0 8px; color: #007bff; font-size: 16px; font-weight: 500; }
    .or-auto h2 { margin: 0 0 16px; font-size: 52px; color: #2b2f62; font-weight: 700; }
    .or-price { background: #f9f9f9; padding: 70px 20px; text-align: center; }
    .or-price h2 { margin: 0 0 10px; font-size: 52px; font-weight: 700; color: rgb(0, 0, 0); }
    .or-price h2 span { color: #2b2f62; }
    .or-plans { max-width: 1140px; margin: 28px auto 0; display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; text-align: left; }
    .or-plan { background: #fff; border-radius: 4px; padding: 28px 22px; }
    .or-plan h3 { margin: 0 0 10px; color: #007bff; font-size: 20px; }
    .or-amount { font-size: 40px; font-weight: 500; line-height: 1.1; }
    .or-amount small { font-size: 24px; font-weight: 500; }
    .or-plan ul { margin: 18px 0 22px; padding-left: 18px; }
    .or-plan li { margin: 14px 0; }
    .or-note { margin: 18px 0 0; }
    .or-contact h3 { margin: 0 0 12px; font-size: 44px; font-weight: 700; color: #2b2f62; line-height: 1.2; }
    .or-form { max-width: 1140px; margin: 0 auto; padding: 10px 20px 48px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .or-form input { width: 100%; box-sizing: border-box; border: 1px solid #ced4da; border-radius: 4px; padding: 12px 14px; font: inherit; font-size: 16px; }
    .or-form button { grid-column: 1 / -1; background: #007bff; color: #fff; border: 0; border-radius: 100px; min-height: 52px; font-size: 20px; cursor: pointer; }
    .or-footer { background: rgb(48, 54, 104); color: #fff; padding: 50px 28px 16px; }
    .or-footer-row { max-width: 1140px; margin: 0 auto; display: grid; grid-template-columns: 1.4fr 1fr 1fr; gap: 24px; }
    .or a.or-footer-word { color: #fff; font-size: 24px; font-weight: 500; }
    .or-footer p { margin: 12px 0; line-height: 1.5; }
    .or-footer small { display: block; margin-top: 12px; }
    .or-social { display: flex; gap: 12px; }
    .or-social a { color: rgb(41, 167, 68); display: inline-flex; }
    .or-social svg { width: 24px; height: 24px; fill: currentColor; }
    .or-credit { max-width: 1140px; margin: 28px auto 0; font-size: 14px; }
    .or a.or-up { position: fixed; right: 30px; bottom: 70px; z-index: 30; width: 48px; height: 54px; box-sizing: border-box; display: flex; align-items: center; justify-content: center; background: rgb(0, 123, 255); color: #fff; border-radius: 0; }
    .or a.or-up span { width: 14px; height: 14px; border-top: 3px solid #fff; border-left: 3px solid #fff; transform: translateY(3px) rotate(45deg); display: block; }
    @media (max-width: 1024px) {
        .or-nav { display: none; }
        .or-burger { display: inline-flex; }
        .or-header.is-open .or-nav { display: flex; flex-direction: column; align-items: flex-start; position: absolute; right: 0; top: 100%; background: #fff; min-width: 180px; padding: 8px 0; box-shadow: 0 8px 24px rgba(0,0,0,.12); z-index: 7; }
        .or-hero, .or-split, .or-plans, .or-footer-row { grid-template-columns: 1fr; }
        .or-hero-copy { max-width: none; }
        .or-features { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 768px) {
        .or-hero h1, .or-hero h1 span { font-size: 28px; }
        .or-dash h2, .or-auto h2, .or-price h2, .or-price h2 span { font-size: 32px; }
    }
    @media (min-width: 1025px) {
        .or-bar { padding: 10px 104px 10px 80px; }
        .or-nav { position: absolute; left: 554px; top: 0; bottom: 0; margin: 0; align-items: center; }
    }
    @media (max-width: 575px) {
        .or a.or-go { display: none; }
        .or-bar { flex-direction: column; align-items: center; justify-content: center; gap: 8px; min-height: 95px; padding: 10px 16px; }
        .or-end { width: 100%; justify-content: center; gap: 0; }
        .or-hero-copy, .or-hero h1 { width: 100%; max-width: none; }
        .or a.or-start { display: inline-block; box-sizing: border-box; width: 225px; max-width: 100%; white-space: normal; text-align: center; padding: 16px 28px; line-height: 1.45; }
        .or-features, .or-form { grid-template-columns: 1fr; }
        .or-form button { grid-column: auto; }
    }
/* mw-menu-close */
.or-header.is-open .or-burger { position: relative; }
.or-header.is-open .or-burger span { visibility: hidden; }
.or-header.is-open .or-burger::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="or" id="top">
    <header class="or-header">
        <div class="or-bar">
            <a class="or-word" href="#top">Office Routine</a>
            <div class="or-end">
                <nav aria-label="Primary">
                    <ul class="or-nav">
                        <li><a class="or-home" href="#top">Home</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </nav>
                <a class="or-go" href="#pricing">Go Premium</a>
                <button class="or-burger" type="button" aria-label="Menu" aria-expanded="false"><span></span></button>
            </div>
        </div>
    </header>

    <section class="or-hero">
        <video controls autoplay muted playsinline poster="{{ template_asset('img/routine/kitchen-poster.jpg') }}?v=2" src="{{ template_asset('img/routine/office-routine.mp4') }}?v=2"></video>
        <div class="or-hero-copy">
            <h1><span>Everyone<br>will clean the coffee machine.</span></h1>
            <p>Ease the office chores and create a collaboration culture. Our app will distribute the tasks among your team evenly and notify them when their turn comes.</p>
            <a class="or-start" href="#pricing">Get Started for Free</a>
        </div>
    </section>

    <section class="or-features" id="features">
        <article>
            <div class="or-ico" aria-hidden="true"><i class="mw-micon-solid-Magic-Wand"></i></div>
            <h5><span>Automate Chores</span></h5>
            <p>Set it up once, and let things flow in the office.</p>
        </article>
        <article>
            <div class="or-ico" aria-hidden="true"><i class="mw-micon-solid-Arrow-Around"></i></div>
            <h5>Exchange Tasks</h5>
            <p>Someone can not do it today, no problem, they can switch with another co-worker.</p>
        </article>
        <article>
            <div class="or-ico" aria-hidden="true"><i class="mw-micon-solid-People-onCloud"></i></div>
            <h5>Team<br>Collaboration</h5>
            <p>Increase co-workers team-oriented skill on the fly.</p>
        </article>
        <article>
            <div class="or-ico" aria-hidden="true"><i class="mw-micon-solid-Teacher"></i></div>
            <h5>On-time Reminders</h5>
            <p>We make sure co-worker is being reminded on time.</p>
        </article>
    </section>

    <section class="or-split or-dash" id="dashboard">
        <div>
            <h2><span>Dashboard to <br>manage <br>everything</span></h2>
            <p>Office routine needs to be setup once, <br>but if you want to intervente, we got you covered.</p>
            <div class="or-pills">
                <a class="or-blue" href="#dashboard">Your Tasks Managment</a>
                <a class="or-blue" href="#dashboard">Calendars Managment</a>
            </div>
        </div>
        <img src="{{ template_asset('img/routine/screen-01.png') }}?v=2" alt="Dashboard screen">
    </section>

    <section class="or-split or-auto">
        <img src="{{ template_asset('img/routine/screenshot-1.png') }}?v=2" alt="Automated tasks screen">
        <div>
            <p class="or-kicker">Advice looking</p>
            <h2>Automated</h2>
            <p>Set up the app once and then let it make its magic.The app will take care of the reccuring tasks, assigning them, notify employees and sync the new employees automatically, you do not need to add them.</p>
            <a class="or-blue" href="#pricing">View Our Pricing and Start Now</a>
        </div>
    </section>

    <section class="or-price" id="pricing">
        <h2><span>Go Premium. Be Happy</span></h2>
        <p>Check our service for free and switch to a paid plan to have access to all the extras and new things.</p>
        <div class="or-plans">
            <article class="or-plan">
                <h3>Start Free</h3>
                <div class="or-amount">Free</div>
                <ul>
                    <li>20 User Tasks</li>
                    <li>5 GB of Store</li>
                    <li>Theme Customization</li>
                    <li>Free Email Support</li>
                    <li>Security Suite</li>
                </ul>
                <a class="or-blue" href="#contact">Get Started</a>
            </article>
            <article class="or-plan">
                <h3>Switch to Pro</h3>
                <div class="or-amount"><small>$</small>39<small>/monthly</small></div>
                <ul>
                    <li>Unlimited Tasks</li>
                    <li>10 GB of Store</li>
                    <li>Theme Customization</li>
                    <li>Free Email Support</li>
                    <li>Security Suite</li>
                </ul>
                <a class="or-blue" href="#contact">Go Pro</a>
            </article>
            <article class="or-plan">
                <h3>Popular</h3>
                <div class="or-amount"><small>$</small>19<small>/monthly</small></div>
                <ul>
                    <li>Unlimited Tasks</li>
                    <li>10 GB of Store</li>
                    <li>Theme Customization</li>
                    <li>Free Email Support</li>
                    <li>Security Suite</li>
                </ul>
                <a class="or-blue" href="#contact">Start Popular</a>
            </article>
        </div>
        <p class="or-note"><strong>Note!</strong> Price may vary from location to location due to local taxation laws and other things.</p>
    </section>

    <section class="or-split or-contact" id="contact">
        <div>
            <p class="or-kicker">Contact</p>
            <h3>Questions? Get in Touch.</h3>
            <p>We will be happy to answer your questions. Send us email and we will answer to your shortly.</p>
        </div>
        <img src="{{ template_asset('img/routine/contact-header-img.png') }}?v=2" alt="Contact illustration">
    </section>
    <form class="or-form" action="#contact" method="get">
        <input type="text" name="name" placeholder="Name" aria-label="Name">
        <input type="email" name="email" placeholder="Email" aria-label="Email">
        <button type="submit">Join</button>
    </form>

    <footer class="or-footer">
        <div class="or-footer-row">
            <div>
                <a class="or-footer-word" href="#top">Office Routine</a>
                <p>Office recurring tasks made simple.<br>Ease the office chores and create<br>a collaboration culture.</p>
            </div>
            <div>
                <small>Phone</small>
                <p>123-456-7890</p>
                <small>Email</small>
                <p>mail@yourcompany.com</p>
                <p>Social</p>
                <div class="or-social">
                    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24"><path d="M20 7.5c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.3 3.3 0 0 0 12 9.6c0 .3 0 .5.1.8-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.5 2.7-.5 0-1-.2-1.5-.4 0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.6 6.6 0 0 1 4 17.6 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1 1.7-1.8z"/></svg></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24"><path d="M6.5 9H4V20h2.5V9zM5.2 4C4.3 4 3.6 4.7 3.6 5.5S4.3 7 5.2 7 6.9 6.3 6.9 5.5 6.2 4 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V20H11V9h2.4v1.5c.4-.7 1.4-1.8 3.3-1.8 2.4 0 4.3 1.6 4.3 5.1V20z"/></svg></a>
                </div>
            </div>
            <div>
                <small>California</small>
                <p>21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                <small>New York</small>
                <p>74 Howell Islands Suite 834 Rochester, NY</p>
            </div>
        </div>
        <p class="or-credit">© All Rights Reserved.</p>
    </footer>
    <a class="or-up" href="#top" aria-label="Back to top"><span></span></a>
</div>
<script>
    document.querySelector('.or-burger').addEventListener('click', function () {
        var open = document.querySelector('.or-header').classList.toggle('is-open');
        this.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
</script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.or-header');
    var btn = document.querySelector('.or-burger');
    var nav = document.querySelector('.or-nav');
    if (!root || !nav) return;
    function isOpen() { return root.classList.contains('is-open'); }
    function closeMenu() {
        root.classList.remove('is-open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</div>
@endsection
