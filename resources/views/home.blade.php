<x-layouts.public title="Reusable Admin UI — Laravel Blade Component Framework">
    <div class="rai-home">
        <section class="rai-hero">
            <div class="rai-hero__content">
                <span class="rai-kicker"><span></span> A reusable UI foundation for Laravel</span>
                <h1>Build admin interfaces <em>with consistency.</em></h1>
                <p class="rai-hero__lead">Reusable Admin UI is a collection of reusable Blade components and interface utilities designed to help Laravel applications share a consistent, practical admin experience.</p>
                <div class="rai-hero__actions">
                    <a class="rai-button rai-button--primary" href="{{ route('playground.index') }}">Explore documentation <span aria-hidden="true">→</span></a>
                    <a class="rai-button rai-button--secondary" href="#installation">View installation</a>
                </div>
                <div class="rai-hero__meta"><span>Laravel 13</span><i></i><span>Blade components</span><i></i><span>Bootstrap 5</span></div>
            </div>
            <div class="rai-hero__visual" aria-label="Illustration of reusable interface building blocks" role="img">
                <div class="rai-visual-glow"></div>
                <div class="rai-ui-window">
                    <div class="rai-ui-window__bar"><b></b><b></b><b></b><span>Admin workspace</span></div>
                    <div class="rai-ui-window__body">
                        <div class="rai-ui-sidebar"><span></span><span></span><span></span><span></span></div>
                        <div class="rai-ui-content">
                            <div class="rai-ui-heading"><span></span><b></b></div>
                            <div class="rai-ui-stats"><span></span><span></span><span></span></div>
                            <div class="rai-ui-panel"><span></span><span></span><span></span><span></span></div>
                        </div>
                    </div>
                </div>
                <span class="rai-float-chip rai-float-chip--top">Reusable components</span>
                <span class="rai-float-chip rai-float-chip--bottom">Blade · Bootstrap</span>
            </div>
        </section>

        <section class="rai-benefits" aria-label="Framework benefits">
            <article><span class="rai-benefit-icon">01</span><h2>Consistent UI</h2><p>Use a shared component language across admin screens and projects.</p></article>
            <article><span class="rai-benefit-icon">02</span><h2>Laravel-native</h2><p>Integrate reusable Blade components into your existing Laravel application.</p></article>
            <article><span class="rai-benefit-icon">03</span><h2>Developer-focused</h2><p>Explore previews, usage examples and component guidance in one place.</p></article>
        </section>

        <section class="rai-install" id="installation">
            <div class="rai-install__intro">
                <span class="rai-kicker">GET STARTED</span>
                <h2>Install the framework</h2>
                <p>Require the package in your Laravel application, publish its assets, and compile your frontend resources.</p>
                <a href="{{ route('playground.index') }}">Read the documentation <span aria-hidden="true">→</span></a>
            </div>
            <div class="rai-code-card">
                <div class="rai-code-card__top"><span><i></i> Terminal</span><span>Installation</span></div>
                <pre><code>composer require reusable-admin-ui/framework

php artisan admin-ui:install

npm install
npm run build</code></pre>
                <p>Then start your Laravel application:</p>
                <pre class="rai-code-card__command"><code>php artisan serve</code></pre>
            </div>
        </section>
        <section class="rai-home-cta">
            <div><span class="rai-kicker">CONTINUE EXPLORING</span><h2>See how the components work.</h2><p>Browse the documentation for component previews and implementation examples.</p></div>
            <a class="rai-button rai-button--primary" href="{{ route('playground.index') }}">Open documentation <span aria-hidden="true">→</span></a>
        </section>
    </div>
</x-layouts.public>
