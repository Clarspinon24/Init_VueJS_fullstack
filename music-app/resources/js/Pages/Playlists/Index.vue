
<template>
    <MusicLayout>
        <template #title>Mes playlists</template>
        <template #content>
            <Playlist 
                v-for="playlist in playlists" 
                :key="playlist.uuid" 
                :playlist="playlist" 
            />
        </template>
        <template #action>
            <Link class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500" :href="route('playlists.create')">Créer une playlist</Link>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Playlist from '@/Components/Playlist.vue';

    export default {
        name:'Index',
        props: {
            playlists: Array
        },
        data() {
            return {
                audio: null,
                currentTrack: null,
            }
        },
        components: {
            MusicLayout,
            Playlist,
        }
      
    }

</script>