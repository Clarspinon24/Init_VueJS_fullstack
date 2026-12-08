<script setup>
defineProps({
    tracks: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <div style="padding: 24px;">
        <h1>Tracks ({{ tracks.length }})</h1>

        <p>coucou</p>
        <p v-if="!tracks.length">Aucun morceau trouvé dans la prop tracks.</p>

        <ul v-else>
            <li v-for="track in tracks" :key="track.id">
                <strong>{{ track.title }}</strong> — {{ track.artist }} ({{ track.play_count }} écoutes)
            </li>
        </ul>

        <pre style="margin-top: 20px; font-size: 12px;">{{ tracks }}</pre>
    </div>
</template>