<template>

    <Head title="Create Post" />
    <Form @submit.prevent="handleSubmit">
        <div class="form-group mt-2">
            <label class="form-label fw-semibold" for="">Title</label>
            <input type="text" class="form-control" v-model="form.title" placeholder="Title" name="title">
            <div class="text-danger" v-if="form.errors.title">{{ form.errors.title }}</div>
        </div>
        <div class="form-group mt-2">
            <label class="form-label fw-semibold" for="">Content</label>
            <textarea name="content" id="content" v-model="form.content" placeholder="Content"
                class="form-control"></textarea>
            <div class="text-danger" v-if="form.errors.content">{{ form.errors.content }}</div>
        </div>
        <div class="form-group mt-2">
            <label class="form-label fw-semibold" for="">Image</label>
            <input type="file" class="form-control" @change="form.image = $event.target.files[0]">
            <!-- <progress v-if="form.progress" :value="form.progress.percentage" :max="100">
                {{ form.progress.percentage }}
            </progress> -->
            <div v-if="form.progress" class="mt-2">
                <progress :value="form.progress.percentage" max="100" class="w-100"></progress>

                <div class="text-center mt-1">
                    {{ form.progress.percentage }}%
                </div>
            </div>
            <div class="text-danger" v-if="form.errors.image">{{ form.errors.image }}</div>
        </div>
        <div class="form-group d-flex gap-2 mt-2">
            <button class="btn btn-primary" type="submit">Create Post</button>
            <Link class="btn btn-dark" view-transition href="/posts">Back</Link>
        </div>
    </Form>
</template>

<script setup lang="ts">
import { Form, Head, Link, router, useForm } from '@inertiajs/vue3';
/**
 * If I using createUser key it save their local state also
 * If I go any page & return back in this page It will remember or recover their state also
 */
const form = useForm('createUser',{
    title: null,
    content: null,
    image: null,
})

const handleSubmit = () => {
    form.post('/posts/store');
}

router.on("error", (event) => console.log(event.detail.errors))
</script>

<style scoped></style>