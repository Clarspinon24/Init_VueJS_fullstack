<template #track>
    <div class="group flex items-center gap-5 p-4 m-4 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-gray-300 transition-all duration-200">

        <!-- Pochette -->
        <div class="relative shrink-0 ">
            <img
                :src="'storage/' + track.image"
                :alt="track.title"
                class="w-16 h-16 rounded-lg object-cover shadow-sm"
            >
        </div>

        <!-- Informations -->
        <div class="flex-1 min-w-0 ">
            <h2 class="font-semibold text-gray-900 truncate text-base">
                {{ track.title }}
            </h2>
            <p class="text-sm text-gray-500 truncate mt-1">
                {{ track.artist }}
            </p>
            <p class="text-xs text-gray-400 mt-2">
                {{ track.plays_count }} écoutes
            </p>
        </div>

        <!-- Lecteur -->
        <button
            @click="play()"
            class="shrink-0 w-12 h-12 flex items-center justify-center rounded-full bg-indigo-600 text-white hover:bg-indigo-700 hover:scale-105 transition-all"
        >
            ▶
        </button>
        <Link v-if="$page.props.isAdmin" class="" :href="route('tracks.edit', {track: track})">Modifier</Link>
        <Link  v-if="$page.props.isAdmin" class="" :href="route('tracks.destroy', {track: track})" method="delete" as="button">Supprimer</Link>
    </div>
</template>


<script>
    export default {
        name: 'Track',
        props: {
            track: Object
        },
        methods: {
            play() {
                this.$emit('play',this.track);
            },
            createTrack() {
                this.$inertia.get('/tracks/create');
            }
        }
    }
</script>