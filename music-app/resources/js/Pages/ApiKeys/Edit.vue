<template>
    <MusicLayout>
        <template #title>
        Modifier la Clef Api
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

                <button  class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500"
                        type="submit"
                >Enregistrer</button>
            </form>
        </template>

        <template #action>
            <button class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500" @click="returnToHome">Retour</button>
        </template>

    </MusicLayout>
</template>
<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue'

    export default {
        name: 'Edit',
        components: {
            MusicLayout,
        },
        methods: {
            returnToHome() {
            this.$inertia.get(route('api-keys.index'))
            },
            submit(){
                this.form.post(route('api-keys.store'));
            }
        },
        props: {
            api: Array
        },
        data(){
            return {
                form:  this.$inertia.form({
                    name: this.api-keys.name,
                })
            }
        }
    }
</script>