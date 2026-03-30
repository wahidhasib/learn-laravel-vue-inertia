<template>
    <div class="card">
        <div class="card-body">
            <p>{{ comment.id }}</p>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    comment: {
        type: Object,
        required: true,
    }
})
</script>