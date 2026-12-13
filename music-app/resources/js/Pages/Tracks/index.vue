
<template>
    <MusicLayout>
        <template #title>musiques</template>
        <template #content>
            <Track 
                v-for="track in filteredTracks" 
                :key="track.uuid" 
                :track="track" 
                @play="handlePlay"
            />
        </template>
        <template #action>
            <input v-model="search" type="search" name="search" id="search">
            <Link class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500" :href="route('tracks.create')">Ajouter une musique</Link>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';

    export default {
        name:'Index',
        props: {
            tracks: Array
        },
        data() {
            return {
                audio: null,
                currentTrack: null,
                search: '',
            }
        },
        components: {
            MusicLayout,
            Track,
        },
        methods: {
            handlePlay(track) {

                if(! this.audio){
                    const link = '/storage/' + track.music;
                    this.audio = new Audio(link);
                    this.currentTrack = track.uuid;
                    this.audio.play();
                }
                else if (this.currentTrack !== track.uuid){
                    this.audio.pause();
                    this.audio.src = link;  
                    this.audio.play();
                } else if (this.audio.paused) {
                    this.audio.play();
                }else {
                    this.audio.pause();
                }

                this.currentTrack = track.uuid;

            }
        },
        computed: {
            filteredTracks() {
                return this.tracks.filter(track =>
                    track.title.toLowerCase().includes(this.search.toLowerCase())
                    || track.artist.toLowerCase().includes(this.search.toLowerCase())
                );
            }
        },
        unmounted() {
            if(this.audio){
                this.audio.pause();
            }
        }
    }

</script>