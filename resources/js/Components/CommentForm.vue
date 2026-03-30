<template>
    <div class="card">
        <div class="card-header">
            <h6 class="card-title">Add Comment</h6>
        </div>
        <div class="card-body">
            <Form @submit.prevent="addComment">
                <div class="form-group">
                    <label for="" class="fw-semibold">Comment</label>
                    <textarea class="form-control" v-model="form.comment" placeholder="Comment"></textarea>
                    <div class="mt-1 text-danger" v-if="form.errors.comment">{{ form.errors.comment }}</div>
                </div>
                <div class="form-group mt-2">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </Form>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Form, useForm, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({
    post_id: {
        type: Number,
        required: true,
    }
})

const form = useForm({
    post_id: props.post_id,
    comment: null
})

const page = usePage()

const addComment = () => {
    form.post(route('comments.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
        }
    });
}

</script>
