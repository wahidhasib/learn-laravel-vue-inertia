<script setup lang="ts">
import { Form, Head, InfiniteScroll, router, useForm } from '@inertiajs/vue3';
import BootstrapModal from '../../Components/BootstrapModal.vue';
import PostList from '../../Components/PostList.vue';
import UserCard from '../../Components/UserCard.vue';

// define the props
const props = defineProps({
    posts: {
        required: true,
        type: Object
    },
    users: {
        type: Object,
        required: true,
    }
})

const form = useForm({
    name: null,
    email: null,
});

const addUser = () => {
    form.post("/users/store", {
        preserveScroll: true,
        onSuccess: () => {
            form.reset(); //clear the inputs

            // hide modal
            const modal = document.getElementById('exampleModal');

            router.reload({
                only: ['users'],
            })
        }
    })
}
</script>

<template>

    <Head title="Posts" />
    <div class="container">
        <PostList :posts="posts"></PostList>

        <!-- Users -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row mb-2">
                    <div class="d-flex justify-content-end align-items-center">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">Add
                            User</button>
                    </div>
                </div>

                
                <InfiniteScroll data="users">

                    <div class="row mb-2 g-3">
                        <div class="col-md-4 col-lg-3" v-for="user in users.data" :key="user.id">
                            <UserCard :user="user" />
                        </div>
                    </div>


                    <!-- Loading indicator -->
                    <template #loading>
                        <div class="text-center mt-4">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2">Loading more users...</p>
                        </div>
                    </template>

                </InfiniteScroll>
            </div>
        </div>
    </div>


    <!-- Bootstrap modal -->
    <BootstrapModal target="exampleModal">
        <template #header>
            <h5>Create New Post</h5>
        </template>

        <Form @submit.prevent="addUser">
            <div class="form-group mt-2">
                <label for="" class="fw-semibold">Name</label>
                <input type="text" v-model="form.name" placeholder="Name" class="form-control">
                <div class="mt-1 text-danger" v-if="form.errors.name">{{ form.errors.name }}</div>
            </div>
            <div class="form-group mt-2">
                <label for="" class="fw-semibold">Email</label>
                <input type="email" v-model="form.email" placeholder="Email" class="form-control">
                <div class="mt-1 text-danger" v-if="form.errors.email">{{ form.errors.email }}</div>
            </div>
            <div class="form-group mt-2">
                <button type="submit" class="btn btn-success">Add User</button>
            </div>
        </Form>

        <template #footer>
            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </template>
    </BootstrapModal>
</template>