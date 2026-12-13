<template>
    <div>
        <nav class="bg-gray-800">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="relative flex h-16 items-center justify-between">
                <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="flex flex-shrink-0 items-center">
                        <Link :href="route('home')">
                            <img class="h-8 w-auto" src="/images/spotify.png">
                        </Link>
                    </div>
                    <div class="hidden sm:ml-6 sm:block">
                    <div class="flex space-x-4">
                        <Link
                            :href="route('tracks.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current().includes('tracks.') ? 'text-white' : 'text-gray-500']"
                        >Mes musiques</Link>

                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('playlists.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current().includes('playlists.') ? 'text-white' : 'text-gray-500']"
                        >Mes playlists</Link>

                        
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('api-keys.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current().includes('api-keys.') ? 'text-white' : 'text-gray-500']"
                        >Mes clefs api</Link>

                        
                    </div>

                    
                    </div>
                </div>
                    <Link
                            v-if="!$page.props.auth.user"
                            :href="route('login')"
                            class="rounded-md px-3 py-2 text-sm font-medium text-white"
                        >Login</Link>
                    <Link
                            v-if="$page.props.auth.user"
                            :href="route('logout')"
                            method="post"
                            class="rounded-md px-3 py-2 text-sm font-medium text-white"
                        >Logout</Link>
                </div>
            </div>
        </nav>
        {{ $page.props.auth.user }}
        <div class="px-16">
            <div class="flex justify-between items-center">
                <h4 class="text-3xl font-bold my-8">
                    <slot name="title" />
                </h4>
                <div>
                    <slot name="action" />
                </div>
            </div>
            <slot name="content" />
        </div>
    </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
    name: 'MusicLayout',
    components: {
        Link,
    }
}
</script>