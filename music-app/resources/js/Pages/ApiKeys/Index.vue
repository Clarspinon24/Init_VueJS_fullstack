<template>
    <MusicLayout>
        <template #title>Mes Clefs Api</template>
        <template #content>
            <div
                v-for="api in apikeys"
                :key="api.uuid"
            >
                {{ api.name }}  
            <Link v-if="$page.props.isAdmin" :href="route('api-keys.edit', api.uuid)">Modifier</Link>
            <Link v-if="$page.props.isAdmin" :href="route('api-keys.destroy', api.uuid)" method="delete" as="button">Supprimer</Link>
    </div>
    <div v-if="$page.props.flash?.VisibleKey" class="rounded bg-yellow-100 p-4 mb-4">
        <p class="font-medium">Copiez cette clef maintenant, elle ne sera plus affichée :</p>
        <code class="break-all">{{ $page.props.flash.VisibleKey }}</code>
        <button type="button" class="ml-2 underline" @click="copy($page.props.flash.VisibleKey)">
            Copier
        </button>
    </div>
    
        </template>
        <template #action>
            <Link
                class="rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-medium leading-5 text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500"
                :href="route('api-keys.create')"
            >
                Créer une clef api
            </Link>
        </template>
    </MusicLayout>
</template>

<script>
import MusicLayout from '@/Layouts/MusicLayout.vue';
import { Link } from '@inertiajs/vue3';

export default {
    name: 'Index',
    props: {
        apikeys: Array,
    },
    components: {
        MusicLayout,
        Link,
    },
    methods: {
    copy(text) {
        navigator.clipboard.writeText(text)
    },
},
};
</script>