<template>
    <MusicLayout>
        <template #title>
            Créer une playlist
        </template>

        <template #content>
            <form class="max-w-sm mx-auto" @submit.prevent="submit">
                <div class="mb-5">
                    <label class="block mb-2.5 text-sm font-medium text-heading" for="title">Titre</label>
                    <input class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" 
                            type="text"
                            name="title" 
                            v-model="form.title"
                            :class="{ 'border-red-500': form.errors.title }"
                            placeholder="Titre">
                </div>
                <div class="text-red-500 text-sm">{{ form.errors.title }}</div>

                <div class="mb-5">
                    <ul>
                        <li
                            v-for ="track in tracks"
                            :key="track.uuid"
                            class="inline"
                            >
                            <label class="block mb-2.5 text-sm font-medium text-heading" :for="track.uuid"></label>
                            <input 
                            :id="track.uuid"
                            v-model="form.tracks"
                            type="checkbox"
                            name="tracks"
                            class="mr-3"
                            >
                        </li>
                    </ul>

                </div>

                <button  class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500"
                        type="submit"
                >Enregistrer</button>
            </form>
        </template>

        <template #action>
            <button class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500" @click="returnToPlaylists">Retour</button>
        </template>

    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Create',
        components: {
            MusicLayout,
        },
        methods: {
            returnToPlaylists() {
                this.$inertia.get('/playlists');
            },
            submit(){
                this.form.post(route('playlists.store'));
            }
        },
        props: {
            tracks: Array
        },
        data(){
            return {
                form:  this.$inertia.form({
                    title: '',
                    tracks: []
                })
            }
        }
    }
</script>