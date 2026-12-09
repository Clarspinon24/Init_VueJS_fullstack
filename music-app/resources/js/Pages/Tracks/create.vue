<template>
    <MusicLayout>
        <template #title>
            Ajouter un morceau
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
                    <label class="block mb-2.5 text-sm font-medium text-heading" for="artist">Artiste</label>
                    <input  class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" 
                            type="text" 
                            name="artist" 
                            v-model="form.artist"
                            :class="{ 'border-red-500': form.errors.artist }"
                            placeholder="Artiste">
                    <div class="text-red-500 text-sm">{{ form.errors.artist }}</div>
                </div>
                <div class="mb-5">
                    <label class="block mb-2.5 text-sm font-medium text-heading" for="music">Musique</label>
                    <input class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" 
                            type="file" 
                            name="music" 
                            placeholder="Musique"
                            :class="{ 'border-red-500': form.errors.music }"
                            @input="form.music = $event.target.files[0]"
                            >
                    <div class="text-red-500 text-sm">{{ form.errors.music }}</div>
                </div>
                <div class="mb-5">
                    <label class="block mb-2.5 text-sm font-medium text-heading" for="image">Image</label>
                    <input  class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" 
                            type="file" 
                            name="image" 
                            placeholder="Image"
                            :class="{ 'border-red-500': form.errors.image }"
                            @input="form.image = $event.target.files[0]"
                    >
                    <div class="text-red-500 text-sm">{{ form.errors.image }}</div>
                </div>
                <button  class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500"
                        type="submit"
                >Enregistrer</button>
            </form>
        </template>

        <template #action>
            <button class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500" @click="returnToTracks">Retour</button>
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
            returnToTracks() {
                this.$inertia.get('/tracks');
            },
            submit(){
                this.form.post(route('tracks.store'));
            }
        },
        data(){
            return {
                form:  this.$inertia.form({
                    title: '',
                    artist: '',
                    music: null,
                    image: null,
                })
            }
        }
    }
</script>