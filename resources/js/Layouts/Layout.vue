<script setup></script>
<template>
    <Head>
        <title>My App</title>
        <meta
            head-key="description"
            name="description"
            content="This is default description "
        />
    </Head>
    <div>
        <header>
            <nav>
                <div style="background-color: white">
                    <Link :href="route('home')">Home</Link>
                    <Link :href="route('about')">About</Link>

                    <div v-if="$page.props.auth.user">
                        <Link :href="route('dashboard')" method="post" type="button" as="button">Dashboard</Link>
                        <Link :href="route('logout')" method="post" type="button" as="button">Logout</Link>
                    </div>
                    <div v-else>
                        <Link :href="route('register')">Register</Link>
                        <Link :href="route('login')">Login</Link>
                    </div>
                </div>
            </nav>
        </header>
        <main>
            <slot></slot>
        </main>
    </div>
</template>
