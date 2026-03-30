<template>
    <div class="col-md-4 mb-2">
        <div class="card">
            <div class="card-body">
                <img :src="post.image" class="img-fluid" alt="">
                <h4 class="font-sm">{{ post.title }}</h4>
                <p>{{ post.content }}</p>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <div class="d-flex gap-1">
                    <button class="btn btn-sm btn-primary">Edit</button>
                <button class="btn btn-sm btn-danger">Delete</button>
                </div>
                <Link :href="route('posts.show', post.id)" class="btn btn-warning" prefetch="mousedown">Show</Link>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';


const props = defineProps({
    post: {
        type: Object,
        requred: true,
    }
})
</script>