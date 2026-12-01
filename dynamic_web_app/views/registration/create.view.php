<?php require base_path('views/partials/header.php') ?>
<?php require base_path('views/partials/nav.php') ?>

<main class="flex min-h-[calc(100vh-8rem)] items-center justify-center px-6 py-12 sm:py-16">
    <section class="w-full max-w-md">
        <div class="mb-8 text-center">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-indigo-600">Create your account</p>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Join us today</h1>
            <p class="mt-3 text-base leading-7 text-slate-600">Sign up with your email and a secure password.</p>
        </div>

        <form method="POST" action="/register" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="space-y-5">
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-800">Email address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100"
                    >

                    <p class="mt-2 text-sm text-red-500 font-semibold">
                        <?php if(isset($errors['email'])) : ?>
                            <?= $errors['email'] ?>
                        <?php endif; ?>
                    </p>
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-800">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Create a password"
                        class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100"
                    >

                    <p class="mt-2 text-sm text-red-500 font-semibold">
                        <?php if(isset($errors['password'])) : ?>
                            <?= $errors['password'] ?>
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <button type="submit" class="mt-7 inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200">
                Create account
            </button>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already have an account?
                <a href="/login" class="font-semibold text-indigo-600 transition hover:text-indigo-700">Sign in</a>
            </p>
        </form>
    </section>
</main>

<?php require base_path('views/partials/footer.php') ?>
