<template>

    <Head title="Show" />
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <Link :href="route('posts.index')" class="btn btn-dark" view-transition>Back</Link>
                    </div>
                    <div class="card-body">
                        <h6>{{ post.title }}</h6>
                        <p>{{ post.content }}</p>
                        <img v-if="post.image" class="img-fluid" :src="`/storage/${post.image}`" alt="sdf">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-8">
                        <CommentForm :post_id="post.id"/>
                    </div>
                </div>

                <!-- success message -->
                 <div v-if="page.props.flash.success" class="alert alert-success mt-2">
                    {{ page.props.flash.success }}
                </div>

                <!-- Comment lists -->
                <Deferred data="comments">
                    <template #fallback>
                        <p class="text-primary">Loading...</p>
                    </template>
                    <div class="row mt-2 g-2">
                        <!-- <div class="mt-2 alert alert-info" v-if="checking">Checking for new comments...</div> -->
                        <div class="col-6 col-sm-4 col-lg-3" v-for="comment in comments.data" :key="comment.id">
                            <CommentItem :comment="comment" />
                        </div>
                    </div>
                    <button class="btn btn-warning mt-2" v-if="comments.next_page_url" @click="loadMore">Load More</button>
                </Deferred>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Deferred, Head, Link, router, usePage, usePoll } from '@inertiajs/vue3';
import { ref } from 'vue';
import { route } from 'ziggy-js';
import CommentForm from '../../Components/CommentForm.vue';
import CommentItem from '../../Components/CommentItem.vue';

const props = defineProps({
    post: {
        type: Object,
        required: true
    },
    comments: {
        type: Object,
    },
})

const page = usePage()

const loadMore = () => {
    router.reload({
        only: ['comments'],
        data: {
            page: props.comments.current_page + 1
        },
        preserveState: true,
        preserveScroll: true,
    })
}


// to set the checking for new comments
const checking = ref(false)

usePoll(5000, {
    only: ['comments'],
    onStart() {
        checking.value = true
    },
    onFinish() {
        checking.value = false
    }
})
</script>