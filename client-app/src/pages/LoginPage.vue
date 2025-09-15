<script setup>
import { useRouter } from 'vue-router';
import { reactive, ref } from 'vue';
import { api } from 'src/boot/axios';

defineProps({
  canResetPassword: {
    type: Boolean,
  },
  status: {
    type: String,
  },
});

const errorMsg = ref(null);
const router = useRouter();
const form = reactive({
  email: '',
  password: '',
  remember: false,
  loading: false,
});
const validate = reactive({
  email: false,
  password: false,
  emailMsg: '',
  passwordMsg: '',
  loading: false,
});

const submit = () => {
  form.loading = true;
  api
    .post('/auth/login', form)
    .then((Response) => {
      form.loading = false;

      const { accessToken, userData } = Response.data;

      localStorage.setItem('userData', JSON.stringify(userData));
      localStorage.setItem('accessToken', JSON.stringify(accessToken));

      router.replace('/');
    })
    .catch((error) => {
      form.loading = false;
      errorMsg.value = JSON.stringify(error);
    });
};
</script>

<template>
  <div
    class="fit row wrap bg-light-blue justify-center items-start content-start"
    style="
      height: 100vh !important;

      background-size: cover;
    "
  >
    <q-card
      class="bg-grey-2"
      style="margin-top: 100px; height: fit-content; width: 350px"
    >
      <q-card-section>
        <center>
          <img src="../assets/icon.png" width="200" height="200" alt="" />
        </center>
        <h5
          align="center"
          class="text-weight-bold mb-0"
          style="margin-bottom: 10px; margin-top: 0px"
        >
          Hurriyat Radio HR & Inventory Management System
        </h5>
      </q-card-section>
      <q-card-section>
        <form @submit.prevent="submit" class="q-gutter-md">
          <q-input
            :error="validate.email"
            filled
            v-model="form.email"
            label="یوزر ایمیل"
            color="dark"
            type="email"
            name="email"
          >
            <template v-slot:error>
              {{ validate.emailMsg }}
            </template>
          </q-input>
          <q-input
            ref="passRef"
            filled
            color="dark"
            v-model="form.password"
            label="پاسورډ"
            type="password"
          />
          <q-separator />
          <div>
            <q-checkbox
              color="secondary"
              label="یاد ساتل"
              v-model="form.remember"
            />
            <q-space></q-space>
          </div>
          <div>
            <q-btn
              :loading="form.loading"
              label="داخلیدل"
              type="submit "
              color="primary full-width"
            />
          </div>
        </form>
        <div contenteditable="true">
          {{ errorMsg }}
        </div>
      </q-card-section>
    </q-card>
  </div>
</template>
