<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    Briefcase,
    CheckCircle2,
    FileText,
    Layers,
    MessageCircle,
    Sparkles,
    Users,
} from '@lucide/vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import { dashboard, login } from '@/routes';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */

const features = [
    {
        icon: Briefcase,
        title: 'Application Pipeline Tracking',
        description:
            'Save job posts, company details, and application dates, then update statuses from Will Apply to Applied, Interview, and Offer in one click.',
        accent: 'bg-sky-500/10 text-sky-600 dark:text-sky-400',
    },
    {
        icon: Users,
        title: 'LinkedIn & Recruiter Contacts',
        description:
            'Store every recruiter, hiring manager, or referral per role—complete with their LinkedIn profile, email, outreach status, and talking points.',
        accent: 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400',
    },
    {
        icon: FileText,
        title: 'Tailored CV Association',
        description:
            'Upload multiple resume versions, set your default CV, and link the exact CV you submitted to each application so you never forget what you sent.',
        accent: 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
    },
    {
        icon: MessageCircle,
        title: 'Direct Link & WhatsApp Support',
        description:
            'Paste a job board URL or a recruiter phone number. Jobfolio automatically detects WhatsApp numbers for instant one-click outreach.',
        accent: 'bg-teal-500/10 text-teal-600 dark:text-teal-400',
    },
    {
        icon: BarChart3,
        title: 'At-a-Glance Dashboard',
        description:
            'Monitor total applications, active interviews, offers, and recent updates from a clean, fast dashboard without spreadsheet clutter.',
        accent: 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
    },
    {
        icon: Layers,
        title: 'Simple, Distraction-Free Workflow',
        description:
            'Designed around how job seekers actually work—no bloated setup, no steep learning curve, just the details you need to land your next role.',
        accent: 'bg-purple-500/10 text-purple-600 dark:text-purple-400',
    },
];

const steps = [
    {
        number: '01',
        title: 'Save the Opportunity',
        description:
            'Add the job title, company name, posting URL or WhatsApp number, and your current application status.',
    },
    {
        number: '02',
        title: 'Link Your CV & Contacts',
        description:
            'Attach the exact resume version you used and log the recruiters or LinkedIn connections you are reaching out to.',
    },
    {
        number: '03',
        title: 'Track Progress to Offer',
        description:
            'Update statuses inline, keep interview notes organized, and review your entire pipeline in seconds.',
    },
];

const previewJobs = [
    {
        title: 'Backend Software Engineer',
        company: 'Acme Cloud',
        status: 'Interview',
        statusClass:
            'bg-amber-500/10 text-amber-700 border-amber-500/20 dark:text-amber-300',
        cv: 'Backend_Laravel_CV.pdf',
        contact: 'Sarah M. • Replied on LinkedIn',
    },
    {
        title: 'Full-Stack Developer',
        company: 'Nova Labs',
        status: 'Applied',
        statusClass:
            'bg-sky-500/10 text-sky-700 border-sky-500/20 dark:text-sky-300',
        cv: 'FullStack_Vue_CV.pdf',
        contact: 'Omar H. • Message Sent',
    },
    {
        title: 'Platform Engineer',
        company: 'Vertex Systems',
        status: 'Offer',
        statusClass:
            'bg-emerald-500/10 text-emerald-700 border-emerald-500/20 dark:text-emerald-300',
        cv: 'Systems_Eng_CV.pdf',
        contact: 'Lina K. • Talent Lead',
    },
];
</script>

<template>
    <Head title="Jobfolio — Job Application & Pipeline Tracker" />

    <div
        class="flex min-h-screen flex-col bg-background text-foreground selection:bg-primary/15"
    >
        <!-- Top Navigation -->
        <header
            class="sticky top-0 z-40 border-b border-border/60 bg-background/85 backdrop-blur-md"
        >
            <div
                class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6"
            >
                <Link href="/" class="flex items-center gap-2.5">
                    <img
                        src="/images/logo.png"
                        alt="Jobfolio"
                        class="h-8 w-auto object-contain dark:hidden"
                    />
                    <img
                        src="/images/logo-dark.png"
                        alt="Jobfolio"
                        class="hidden h-8 w-auto object-contain dark:block"
                    />
                </Link>

                <nav class="flex items-center gap-2 sm:gap-3">
                    <ThemeToggle />

                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        class="inline-flex h-9 items-center gap-1.5 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                    >
                        <span>Dashboard</span>
                        <ArrowRight class="size-3.5" />
                    </Link>

                    <template v-else>
                        <Link
                            :href="login()"
                            class="inline-flex h-9 items-center justify-center rounded-md px-3.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                        >
                            Log in
                        </Link>
                        <!-- @chisel-registration -->
                        <Link
                            :href="register()"
                            class="inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-xs transition-colors hover:bg-primary/90"
                        >
                            Get Started
                        </Link>
                        <!-- @end-chisel-registration -->
                    </template>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <!-- Hero Section -->
            <section
                class="relative overflow-hidden border-b border-border/50 bg-gradient-to-b from-muted/40 via-background to-background py-14 sm:py-20 lg:py-24"
            >
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <div
                        class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12"
                    >
                        <!-- Hero Copy -->
                        <div class="space-y-6 lg:col-span-6">
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/5 px-3.5 py-1 text-xs font-semibold text-primary"
                            >
                                <Sparkles class="size-3.5" />
                                <span>Job Application & Pipeline Tracker</span>
                            </div>

                            <h1
                                class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl lg:text-5xl lg:leading-[1.12]"
                            >
                                Stop relying on memory. Organize your entire job
                                search in one place.
                            </h1>

                            <p
                                class="max-w-xl text-base leading-relaxed text-muted-foreground sm:text-lg"
                            >
                                Keeping track of every saved job post, LinkedIn
                                contact, application status, and CV version
                                quickly gets overwhelming. Jobfolio gives you a
                                single, simple workspace to manage your pipeline
                                from first save to final offer.
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <Link
                                    v-if="$page.props.auth.user"
                                    :href="dashboard()"
                                    class="inline-flex h-11 items-center gap-2 rounded-md bg-primary px-6 text-sm font-semibold text-primary-foreground shadow-sm transition-colors hover:bg-primary/90"
                                >
                                    <span>Go to Dashboard</span>
                                    <ArrowRight class="size-4" />
                                </Link>
                                <template v-else>
                                    <!-- @chisel-registration -->
                                    <Link
                                        :href="register()"
                                        class="inline-flex h-11 items-center gap-2 rounded-md bg-primary px-6 text-sm font-semibold text-primary-foreground shadow-sm transition-colors hover:bg-primary/90"
                                    >
                                        <span>Start Tracking Free</span>
                                        <ArrowRight class="size-4" />
                                    </Link>
                                    <!-- @end-chisel-registration -->
                                    <Link
                                        :href="login()"
                                        class="inline-flex h-11 items-center justify-center rounded-md border border-input bg-background px-6 text-sm font-medium text-foreground shadow-2xs transition-colors hover:bg-muted"
                                    >
                                        Log in
                                    </Link>
                                </template>
                            </div>

                            <div
                                class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-2 text-xs text-muted-foreground"
                            >
                                <span class="flex items-center gap-1.5">
                                    <CheckCircle2
                                        class="size-3.5 text-emerald-500"
                                    />
                                    <span>Track jobs & statuses</span>
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <CheckCircle2
                                        class="size-3.5 text-emerald-500"
                                    />
                                    <span>Link CVs per application</span>
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <CheckCircle2
                                        class="size-3.5 text-emerald-500"
                                    />
                                    <span>Manage LinkedIn contacts</span>
                                </span>
                            </div>
                        </div>

                        <!-- Visual Pipeline Preview -->
                        <div class="lg:col-span-6">
                            <div
                                class="rounded-2xl border border-border/80 bg-card p-5 shadow-lg sm:p-6"
                            >
                                <div
                                    class="mb-4 flex items-center justify-between border-b border-border/60 pb-3"
                                >
                                    <div>
                                        <p
                                            class="text-sm font-semibold text-foreground"
                                        >
                                            Active Pipeline
                                        </p>
                                        <p
                                            class="text-xs text-muted-foreground"
                                        >
                                            Everything tied to each application
                                        </p>
                                    </div>
                                    <span
                                        class="rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-600 dark:text-emerald-400"
                                    >
                                        Live Workspace
                                    </span>
                                </div>

                                <div class="space-y-3">
                                    <div
                                        v-for="item in previewJobs"
                                        :key="item.title"
                                        class="rounded-xl border border-border/60 bg-background/70 p-3.5 transition-colors hover:border-border"
                                    >
                                        <div
                                            class="flex items-start justify-between gap-3"
                                        >
                                            <div>
                                                <p
                                                    class="text-sm font-semibold text-foreground"
                                                >
                                                    {{ item.title }}
                                                </p>
                                                <p
                                                    class="text-xs text-muted-foreground"
                                                >
                                                    {{ item.company }}
                                                </p>
                                            </div>
                                            <span
                                                class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold"
                                                :class="item.statusClass"
                                            >
                                                {{ item.status }}
                                            </span>
                                        </div>

                                        <div
                                            class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 border-t border-border/40 pt-2.5 text-[11px] text-muted-foreground"
                                        >
                                            <span
                                                class="inline-flex items-center gap-1"
                                            >
                                                <FileText
                                                    class="size-3 text-primary"
                                                />
                                                <span>{{ item.cv }}</span>
                                            </span>
                                            <span
                                                class="inline-flex items-center gap-1"
                                            >
                                                <Users
                                                    class="size-3 text-sky-600 dark:text-sky-400"
                                                />
                                                <span>{{ item.contact }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Why Jobfolio / Story Section -->
            <section
                class="border-b border-border/50 bg-muted/20 py-14 sm:py-16"
            >
                <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
                    <h2
                        class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl"
                    >
                        Built from a real job search problem
                    </h2>
                    <p
                        class="mt-4 text-sm leading-relaxed text-muted-foreground sm:text-base"
                    >
                        When you are actively applying, details scatter fast:
                        saved job posts across tabs, conversations with
                        recruiters on LinkedIn, notes about each company, and
                        multiple versions of your CV. Jobfolio replaces
                        scattered notes and spreadsheets with a focused workflow
                        where every job, contact, status, and resume stays
                        connected and easy to revisit.
                    </p>
                </div>
            </section>

            <!-- Features & Benefits Grid -->
            <section class="py-16 sm:py-20">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <div class="mx-auto mb-12 max-w-2xl text-center">
                        <h2
                            class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl"
                        >
                            Everything you need, nothing you don't
                        </h2>
                        <p
                            class="mt-3 text-sm text-muted-foreground sm:text-base"
                        >
                            Practical tools to keep your applications, outreach,
                            and resumes organized without extra complexity.
                        </p>
                    </div>

                    <div
                        class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3"
                    >
                        <div
                            v-for="feature in features"
                            :key="feature.title"
                            class="rounded-xl border border-border/70 bg-card p-6 shadow-2xs transition-shadow hover:shadow-md"
                        >
                            <div
                                class="mb-4 inline-flex size-10 items-center justify-center rounded-lg"
                                :class="feature.accent"
                            >
                                <component :is="feature.icon" class="size-5" />
                            </div>
                            <h3 class="text-base font-semibold text-foreground">
                                {{ feature.title }}
                            </h3>
                            <p
                                class="mt-2 text-sm leading-relaxed text-muted-foreground"
                            >
                                {{ feature.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- How It Works -->
            <section
                class="border-t border-border/50 bg-muted/20 py-16 sm:py-20"
            >
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <div class="mx-auto mb-12 max-w-2xl text-center">
                        <h2
                            class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl"
                        >
                            A simple workflow from save to offer
                        </h2>
                        <p
                            class="mt-3 text-sm text-muted-foreground sm:text-base"
                        >
                            Get started in under a minute and keep every
                            application easy to follow up on.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                        <div
                            v-for="step in steps"
                            :key="step.number"
                            class="rounded-xl border border-border/70 bg-card p-6"
                        >
                            <span
                                class="inline-block text-xs font-bold tracking-wider text-primary"
                            >
                                STEP {{ step.number }}
                            </span>
                            <h3
                                class="mt-2 text-base font-semibold text-foreground"
                            >
                                {{ step.title }}
                            </h3>
                            <p
                                class="mt-2 text-sm leading-relaxed text-muted-foreground"
                            >
                                {{ step.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Final CTA -->
            <section class="border-t border-border/50 py-16 sm:py-20">
                <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
                    <h2
                        class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl"
                    >
                        Ready to organize your job search?
                    </h2>
                    <p
                        class="mx-auto mt-3 max-w-xl text-sm text-muted-foreground sm:text-base"
                    >
                        Jobfolio is live and free to use. Create an account,
                        upload your CV, and start tracking your applications in
                        one place.
                    </p>
                    <div
                        class="mt-7 flex flex-wrap items-center justify-center gap-3"
                    >
                        <Link
                            v-if="$page.props.auth.user"
                            :href="dashboard()"
                            class="inline-flex h-11 items-center gap-2 rounded-md bg-primary px-6 text-sm font-semibold text-primary-foreground shadow-sm transition-colors hover:bg-primary/90"
                        >
                            <span>Open Dashboard</span>
                            <ArrowRight class="size-4" />
                        </Link>
                        <template v-else>
                            <!-- @chisel-registration -->
                            <Link
                                :href="register()"
                                class="inline-flex h-11 items-center gap-2 rounded-md bg-primary px-6 text-sm font-semibold text-primary-foreground shadow-sm transition-colors hover:bg-primary/90"
                            >
                                <span>Create Free Account</span>
                                <ArrowRight class="size-4" />
                            </Link>
                            <!-- @end-chisel-registration -->
                            <Link
                                :href="login()"
                                class="inline-flex h-11 items-center justify-center rounded-md border border-input bg-background px-6 text-sm font-medium text-foreground shadow-2xs transition-colors hover:bg-muted"
                            >
                                Log in
                            </Link>
                        </template>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-border/60 bg-background py-6">
            <div
                class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 text-xs text-muted-foreground sm:flex-row sm:px-6"
            >
                <p>
                    &copy; {{ new Date().getFullYear() }} Jobfolio. Built for
                    organized job seekers.
                </p>
                <div class="flex items-center gap-4">
                    <Link
                        :href="login()"
                        class="transition-colors hover:text-foreground"
                    >
                        Log in
                    </Link>
                    <!-- @chisel-registration -->
                    <Link
                        :href="register()"
                        class="transition-colors hover:text-foreground"
                    >
                        Register
                    </Link>
                    <!-- @end-chisel-registration -->
                </div>
            </div>
        </footer>
    </div>
</template>
