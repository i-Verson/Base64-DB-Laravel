<script setup lang="js">
import InputText from 'primevue/inputtext';
import Button from 'primevue/button';
import axios from 'axios';
import { useToast } from 'primevue/usetoast';
import { onMounted, ref } from 'vue';
import Toast from 'primevue/toast';
import { router } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import Message from 'primevue/message';
import ProgressSpinner from 'primevue/progressspinner';
import Dialog from 'primevue/dialog';

const page = usePage();
const message = page.props.message;

const toast = useToast();
const dbhost = ref('');
const dbport = ref('');
const dbdatabase = ref('');
const dbusername = ref('');
const dbpassword = ref('');
const isLoading = ref(false);
const isLoadingUpdated = ref(false);

const updateENV = async() =>{
    isLoading.value = true;
    isLoadingUpdated.value = true;
    try{
        if(!dbhost.value || !dbdatabase.value || !dbpassword.value || !dbport.value || !dbusername.value){
            toast.add({severity:'error', summary:'All fields are required!', detail:'Input on all fields.', life: 3000});
            return false;
        }
        const formData  = new FormData();
        formData.append('hostname', dbhost.value);
        formData.append('portnumber', dbport.value);
        formData.append('databasename', dbdatabase.value);
        formData.append('username', dbusername.value);
        formData.append('password', dbpassword.value);
        axios.post('/updateENV', formData)
        toast.add({severity:'success', summary:'Successfully Updated', detail:'Successfully Updated the ENV.', life:3000});
        router.visit('/login');
    }catch(error){
        console.warn('Error', error);
    }finally{
        isLoading.value=false;
    }

}
</script>
<template>
    <Toast></Toast>
    <Dialog v-model:visible="isLoadingUpdated" :closable="false" class="w-screen h-screen px-4 py-4">
        <div class="flex flex-col w-full max-h-screen h-98 items-center justify-center">
            <ProgressSpinner />
            <p>Environment is restarting. Please wait...</p>
        </div>
    </Dialog>

<div class="flex items-center justify-center w-screen h-screen">
    <div class=" flex flex-col items-center justify-center">
        <h1 class="text-3xl">Configure the Database you are going to use.</h1>
        <div class="px-4 py-4" v-if="message">
            <Message severity="error">{{ message }} Input Database Config again.</Message>

        </div>
            <div class="px-4 py-4 flex flex-col space-y-2">
                <InputText placeholder="DB_HOST" v-model="dbhost" :disabled="isLoading"></InputText>
                <InputText placeholder="DB_PORT" v-model="dbport" :disabled="isLoading"></InputText>
                <InputText placeholder="DB_DATABASE" v-model="dbdatabase" :disabled="isLoading"></InputText>
                <InputText placeholder="DB_USERNAME" v-model="dbusername" :disabled="isLoading"></InputText>
                <InputText placeholder="DB_PASSWORD" v-model="dbpassword" :disabled="isLoading"></InputText>
                <Button @click="updateENV" label="Update" :disabled="isLoading" ></Button>
            </div>

    </div>
</div>
</template>