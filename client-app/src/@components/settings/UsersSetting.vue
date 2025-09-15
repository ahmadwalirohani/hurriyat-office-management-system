<script setup lang="ts">
import { Ref, onBeforeMount, reactive, ref } from 'vue';
import SettingsCustomDialog from './SettingsCustomDialog.vue';
import { USER_SERVICE } from 'src/services/user';
import ValidateForm from 'src/plugins/Validator';
import { api } from 'src/boot/axios';
import { AxiosError, AxiosResponse } from 'axios';
import { useQuasar } from 'quasar';

const dialogRef = ref(null);
const addDialogRef: Ref<HTMLFormElement | null> = ref(null);
const rows: Ref<Array<any>> = ref([]);
const formReference = ref(null);
const $Q = useQuasar();

const userDataModel = reactive({
  name: null,
  password: null,
  role: null,
  photo: null,
  email: null,
  id: null,
  is_update: false,
  loading: false,
  preview_photo: '/user-avatar.png',
  clearModel: function () {
    this.email = null;
    this.name = null;
    this.role = null;
    this.photo = null;
    this.preview_photo = '/user-avatar.png';
    this.password = null;
    this.is_update = false;
    this.id = null;

    addDialogRef.value?.toggleDialogStatus(false);
  },
  Validation: {
    name: false,
    password: false,
    email: false,
  },
});

const columns = [
  { name: 'actions', label: '', field: 'actions' },
  {
    name: 'id',
    required: true,
    label: 'ایډي',
    align: 'left',
    field: (row: any) => row.id,
    format: (val: any) => `${val}`,
    sortable: true,
  },
  {
    name: 'name',
    align: 'center',
    label: 'نوم',
    field: 'name',
    sortable: true,
  },
  {
    name: 'email',
    align: 'center',
    label: 'ایمیل ادرس',
    field: 'email',
    sortable: true,
  },
  { name: 'role', label: 'رول', field: 'role' },
];

const previewUploadedFn = (v: any) => {
  if (true) {
    let reader = new FileReader();
    reader.onload = function () {
      userDataModel.preview_photo = (event as any).target.result;
    };
    reader.readAsDataURL(v);
  }
};

const submitUserForm = (): void => {
  const vdForm = new ValidateForm(userDataModel, {
    name: ['required', ''],
    password: ['required', ''],
    email: ['required', ''],
  });

  if (vdForm.validate().is_form_valid) {
    userDataModel.loading = true;

    api
      .postForm('/users', userDataModel)
      .then((Response: AxiosResponse) => {
        $Q.notify({
          message: 'عملیه په بریا سره ترسره سوه',
          color: 'green',
        });

        userDataModel.clearModel();
        rows.value = Response.data;
      })
      .catch((Error: AxiosError<any>) => {
        $Q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (userDataModel.loading = false));
  }
};

const deleteUser = (row: any): void => {
  row.loading = true;

  api
    .delete('/users/' + row.id)
    .then((Response) => {
      $Q.notify({
        message: 'عملیه په بریا سره ترسره سول',
        color: 'green',
      });

      rows.value = Response.data;
    })
    .finally(() => (row.loading = false));
};

const toggleDialogStatus = (status: boolean): void =>
  (dialogRef.value as any)?.toggleDialogStatus(status);

defineOptions({
  name: 'UsersSetting',
});

defineExpose({
  toggleDialogStatus,
});

onBeforeMount(async () => {
  if (rows.value.length == 0) rows.value = await USER_SERVICE.getUser();
});
</script>
<template>
  <SettingsCustomDialog
    :style-options="{ width: '700px', maxWidth: '80vw', height: '650px' }"
    ref="dialogRef"
    title="یوزرانو تنظیم"
  >
    <template #body>
      <q-table
        class="sticky-table"
        flat
        dense
        :rows="rows"
        :columns="columns as any"
        row-key="name"
      >
        <template #body-cell-actions="props">
          <q-td>
            <q-btn-group flat>
              <q-btn
                icon="edit"
                @click="
                  () => {
                    userDataModel.is_update = true;
                    userDataModel.name = props.row.name;
                    userDataModel.id = props.row.id;
                    userDataModel.email = props.row.email;
                    userDataModel.role = {
                      label: props.row.role == 'admin' ? 'آډمین' : 'منابع بشري',
                      value: props.row.role,
                    } as any;
                    userDataModel.preview_photo = props.row.photo;
                    (addDialogRef as any)?.toggleDialogStatus(true)
                  }
                "
                size="sm"
                dense
                flat
              />
              <q-btn
                icon="delete"
                @click="deleteUser(props.row)"
                size="sm"
                dense
                :loading="props.row.loading"
                flat
              />
            </q-btn-group>
          </q-td>
        </template>
      </q-table>
    </template>
    <template #footer>
      <q-btn
        icon="add"
        @click="()=> (addDialogRef as any).toggleDialogStatus(true) "
        >نوی اضافه</q-btn
      >
    </template>
  </SettingsCustomDialog>

  <SettingsCustomDialog
    :style-options="{ width: '400px', maxWidth: '60vw', height: '550px' }"
    ref="addDialogRef"
    title="یوزر اضافه کول"
  >
    <template #body>
      <form ref="formReference" class="row q-col-gutter-y-md">
        <div class="col-md-12">
          <div
            style="
              height: 120px;
              border: 2px dashed;
              width: 120px;
              margin: auto;
            "
          >
            <q-img
              :src="`https://api.hurriyat.net${
                userDataModel.preview_photo || '/user-avatar.png'
              }`"
            />
          </div>
        </div>
        <div class="col-md-12">
          <q-input
            filled
            dense
            square
            color="dark"
            stacked
            name="name"
            label="یوزر نوم*  "
            v-model="userDataModel.name"
            :error="userDataModel.Validation.name"
            hide-bottom-space
          />
        </div>
        <div class="col-md-12">
          <q-input
            filled
            dense
            square
            color="dark"
            stacked
            name="email"
            label="یوزر  ایمیل ادرس*  "
            v-model="userDataModel.email"
          />
        </div>
        <div class="col-md-12">
          <q-input
            filled
            dense
            square
            color="dark"
            stacked
            name="password"
            label="یوزر پاسورډ*  "
            hide-bottom-space
            :error="userDataModel.Validation.password"
            type="password"
            v-model="userDataModel.password"
          />
        </div>
        <div class="col-md-12">
          <q-select
            filled
            dense
            square
            color="dark"
            stacked
            :options="[
              {
                label: 'آډمین',
                value: 'admin',
              },
              {
                label: 'منابع بشري مسؤل',
                value: 'hr_manager',
              },
              {
                label: '  مالي ګدامداري مسؤل',
                value: 'stock_manager',
              },
            ]"
            name="role"
            label="یوزر رول*  "
            v-model="userDataModel.role"
          />
        </div>
        <div class="col-md-12">
          <q-file
            filled
            dense
            square
            color="dark"
            name="photo"
            stacked
            @update:model-value="previewUploadedFn"
            accept="image/*"
            label="یوزر عکس*  "
            v-model="userDataModel.photo"
          />
        </div>
      </form>
    </template>
    <template #footer>
      <q-btn
        class="full-width"
        :loading="userDataModel.loading"
        @click="submitUserForm"
        >ثبت</q-btn
      >
    </template>
  </SettingsCustomDialog>
</template>

<style lang="sass">
.sticky-table
  /* height or max-height is important */
  height: 100%

  .q-table__top,
  .q-table__bottom,
  thead tr:first-child th
    /* bg color is important for th; just specify one */
    background-color: #e0e0e0

  thead tr th
    position: sticky
    z-index: 1
  thead tr:first-child th
    top: 0

  /* this is when the loading indicator appears */
  &.q-table--loading thead tr:last-child th
    /* height of all previous header rows */
    top: 48px

  /* prevent scrolling behind sticky top row on focus */
  tbody
    /* height of all previous header rows */
    scroll-margin-top: 48px
</style>
