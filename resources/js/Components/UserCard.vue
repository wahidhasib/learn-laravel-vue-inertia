<template>
    <div class="card">
        <div class="card-body">
            <h5>{{ user.id }}</h5>
            <p class="fw-semibold">{{ user.name }}</p>
            <p>{{ user.email }}</p>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    user: {
        type: Object,
        required: true,
    }
})
</script>