<script setup lang="ts">
import { AxiosError } from 'axios';
import { useQuasar } from 'quasar';
import { api } from 'src/boot/axios';
import ValidateForm from 'src/plugins/Validator';
import { onBeforeMount, reactive, Ref, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import profile from '../assets/profile.png';

const $q = useQuasar();
const imageUploaderRef = ref();
const fileUploaderRef = ref();
const route = useRoute();
const router = useRouter();

const imagePreview = ref(profile);
const storeLoading: Ref<boolean> = ref(false);
const formModel = reactive({
  name: null,
  father_name: null,
  grand_fa_name: null,
  original_address: null,
  current_address: null,
  dob: null,
  blood_group: null,
  national_id: null,
  nationality: null,
  militery_status: null,
  image: null,
  job_title: null,
  position: null,
  salary: null,
  shift: null,
  contract_type: null,
  job_start_date: null,
  edu_description: null,
  edu_level: null,
  edu_field_of_study: null,
  edu_start_date: null,
  edu_end_date: null,
  facebook: null,
  whatsapp: null,
  department: null,
  youtube: null,
  email: null,
  mobile: null,
  twitter: null,
  attachements: [] as any,
  is_update: false,
  id: null,
  Validation: {
    name: false,
    father_name: false,
    national_id: false,
    current_address: false,
    original_address: false,
    department: false,
  },
});

const uploadImage = (v: any) => {
  if (true) {
    let reader = new FileReader();
    reader.onload = function () {
      imagePreview.value = (event as any).target.result;
    };
    reader.readAsDataURL(v);
  }
};

const showUploader = () => {
  imageUploaderRef.value.pickFiles();
};

const submitData = () => {
  const vd = new ValidateForm(formModel, {
    name: ['required', ''],
    father_name: ['required', ''],
    national_id: ['required', ''],
    original_address: ['required', ''],
    current_address: ['required', ''],
    department: ['required', ''],
  }).validate();

  if (vd.is_form_valid) {
    storeLoading.value = true;
    api
      .postForm('/employee', formModel)
      .then(() => {
        $q.notify({
          message: 'کارمند په کامیابی سره ثبت سو',
          color: 'green',
        });

        clearForm();
        router.push('list-employee');
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (storeLoading.value = false));
  }
};

const clearForm = () => {
  formModel.name = null;
  formModel.father_name = null;
  formModel.grand_fa_name = null;
  formModel.original_address = null;
  formModel.current_address = null;
  formModel.dob = null;
  formModel.blood_group = null;
  formModel.department = null;
  formModel.national_id = null;
  formModel.nationality = null;
  formModel.militery_status = null;
  formModel.image = null;
  formModel.is_update = false;
  formModel.id = null;
  formModel.job_title = null;
  formModel.position = null;
  formModel.salary = null;
  formModel.shift = null;
  formModel.contract_type = null;
  formModel.job_start_date = null;
  formModel.edu_description = null;
  formModel.edu_level = null;
  formModel.edu_field_of_study = null;
  formModel.edu_start_date = null;
  formModel.edu_end_date = null;
  formModel.facebook = null;
  formModel.whatsapp = null;
  formModel.youtube = null;
  formModel.email = null;
  formModel.mobile = null;
  formModel.twitter = null;
  formModel.attachements = [];
  fileUploaderRef.value.reset();
  imagePreview.value = profile;
};

const onUpload = (files: any) => formModel.attachements.push(...files);

onBeforeMount(async () => {
  if (route.params.id) {
    const employee: any = JSON.parse(localStorage.getItem('employee') || '{}');
    formModel.name = employee.name;
    formModel.father_name = employee.father_name;
    formModel.grand_fa_name = employee.grand_fa_name;
    formModel.original_address = employee.original_address;
    formModel.current_address = employee.current_address;
    formModel.dob = employee.dob;
    formModel.blood_group = employee.blood_group;
    formModel.department = employee.department;
    formModel.national_id = employee.national_id;
    formModel.nationality = employee.nationality;
    formModel.militery_status = employee.militery_status;
    formModel.image = employee.image;
    formModel.job_title = employee.job_title;
    formModel.position = employee.position;
    formModel.salary = employee.salary;
    formModel.shift = employee.shift;
    formModel.contract_type = employee.contract_type;
    formModel.job_start_date = employee.job_start_date;
    formModel.edu_description = employee.edu_description;
    formModel.edu_level = employee.edu_level;
    formModel.edu_field_of_study = employee.edu_field_of_study;
    formModel.edu_start_date = employee.edu_start_date;
    formModel.edu_end_date = employee.edu_end_date;
    formModel.facebook = employee.facebook;
    formModel.whatsapp = employee.whatsapp;
    formModel.youtube = employee.youtube;
    formModel.email = employee.email;
    formModel.mobile = employee.mobile;
    formModel.twitter = employee.twitter;
    formModel.is_update = true;
    formModel.id = employee.id;
    // formModel.attachements = [];
    // fileUploaderRef.value.reset();
    imagePreview.value = employee.image;
    // Function to detect MIME type based on the magic number (file signature)
    function detectFileTypeFromBlob(blob: any) {
      return new Promise((resolve, reject) => {
        const reader = new FileReader();

        reader.onloadend = () => {
          const arrayBuffer = reader.result;
          const uint8Array = new Uint8Array(arrayBuffer as any);
          const magicBytes = uint8Array.slice(0, 4); // Read first 4 bytes
          const magicHex = magicBytes.reduce(
            (acc, byte) => acc + byte.toString(16).padStart(2, '0'),
            ''
          );

          const mimeTypes: { [key: string]: string } = {
            '89504e47': 'image/png', // PNG file signature
            '47494638': 'image/gif', // GIF file signature
            ffd8ffe0: 'image/jpeg', // JPEG file signature
            '25504446': 'application/pdf', // PDF file signature
            '504b0304': 'application/zip', // ZIP file signature (common for .zip and .docx)
          };

          const detectedMimeType =
            mimeTypes[magicHex] || 'application/octet-stream'; // Default MIME type if not detected
          resolve(detectedMimeType);
        };

        reader.onerror = (error) => {
          reject('Error reading file: ' + error);
        };

        // Read the first few bytes of the file to determine its type
        reader.readAsArrayBuffer(blob.slice(0, 4));
      });
    }

    const attachments = (employee as { attachments: Array<string> })
      .attachments;

    attachments.forEach((doc) => {
      doc = doc.substring(doc.lastIndexOf('/') + 1); // Extract filename

      fetch(`https://api.hurriyat.net/download/${doc}`)
        .then((response) => {
          if (response.ok) {
            return response.blob(); // Get the file as a Blob
          } else {
            throw new Error('File not found');
          }
        })
        .then((blob) => {
          // Detect MIME type dynamically
          detectFileTypeFromBlob(blob)
            .then((mimeType) => {
              console.log(`Detected MIME type for ${doc}: ${mimeType}`);

              // Now, create the File object with the detected MIME type
              const file = new File([blob], doc, { type: mimeType as any });

              // Simulate FileList if needed and add to the file uploader
              const fileList = createFileList(file);
              fileUploaderRef.value.addFiles(fileList);
            })
            .catch((error) => {
              console.error('Error detecting MIME type:', error);
            });
        })
        .catch((error) => {
          console.error('Error downloading the file:', error);
        });
    });
  }
});

function createFileList(file: any) {
  const dataTransfer = new DataTransfer();
  dataTransfer.items.add(file);
  return dataTransfer.files; // This is a FileList
}
</script>

<template>
  <q-page padding>
    <q-card
      :style="
        $q.screen.gt.xs
          ? { height: $q.screen.height - 100 + 'px' }
          : { height: 'fit-content' }
      "
    >
      <q-item>
        <q-item-section>
          <q-item-label class="text-weight-bold row">
            <div>شخصي معلومات !</div>
          </q-item-label>
          <div class="row q-col-gutter-x-md q-mt-md q-col-gutter-y-md">
            <div class="col-2">
              <q-input
                v-model="formModel.name"
                :error="formModel.Validation.name"
                hide-bottom-space
                label="نوم : *"
                dense
                filled
              />
            </div>
            <div class="col-2">
              <q-input
                v-model="formModel.father_name"
                :error="formModel.Validation.father_name"
                hide-bottom-space
                label="د پلار  نوم : *"
                dense
                filled
              />
            </div>
            <div class="col-2">
              <q-input
                v-model="formModel.grand_fa_name"
                label="د نیکه نوم : *"
                dense
                filled
              />
            </div>
            <div class="col-2">
              <q-input
                v-model="formModel.original_address"
                label="اصلي ادرس : *"
                dense
                :error="formModel.Validation.original_address"
                hide-bottom-space
                filled
              />
            </div>
            <div class="col-2">
              <q-input
                v-model="formModel.current_address"
                label="فعلی سکونت : *"
                dense
                :error="formModel.Validation.current_address"
                hide-bottom-space
                filled
              />
            </div>
            <div class="col-2"></div>
            <div class="col-2">
              <q-input
                v-model="formModel.dob"
                label="د پیدایښت کال : *"
                dense
                filled
                mask="date"
                :rules="['date']"
              >
                <template v-slot:append>
                  <q-icon name="event" class="cursor-pointer">
                    <q-popup-proxy
                      cover
                      transition-show="scale"
                      transition-hide="scale"
                    >
                      <q-date calendar="persian" v-model="formModel.dob">
                        <div class="row items-center justify-end">
                          <q-btn
                            v-close-popup
                            label="Close"
                            color="primary"
                            flat
                          />
                        </div>
                      </q-date>
                    </q-popup-proxy>
                  </q-icon>
                </template>
              </q-input>
            </div>
            <div class="col-2">
              <q-input
                label="ویني ګروپ : *"
                v-model="formModel.blood_group"
                dense
                filled
              />
            </div>
            <div class="col-2">
              <q-input
                label="تذکره نمبر : *"
                v-model="formModel.national_id"
                dense
                :error="formModel.Validation.national_id"
                hide-bottom-space
                filled
              />
            </div>
            <div class="col-2">
              <q-input
                label="قومیت : *"
                v-model="formModel.nationality"
                dense
                filled
              />
            </div>

            <div class="col-2">
              <q-input
                label="سیاسي او جهادي تړاو : *"
                v-model="formModel.militery_status"
                dense
                filled
              />
            </div>
          </div>
        </q-item-section>
        <q-item-section avatar style="width: 200px">
          <img :src="imagePreview" width="170" />
          <q-btn
            label="عکس انتخاب"
            push
            color="primary"
            dense
            size="sm"
            class="full-width q-mt-sm"
            @click="showUploader"
          />
          <q-file
            type="file"
            ref="imageUploaderRef"
            accept="image/*"
            style="display: none"
            v-model="formModel.image"
            v-on:update:model-value="uploadImage"
          />
        </q-item-section>
      </q-item>

      <q-separator />

      <q-card-section horizontal style="height: 55dvh">
        <q-card-section class="col-3 q-gutter-y-md">
          <div class="text-subtitle2">د دندي معلومات</div>
          <q-input
            v-model="formModel.job_title"
            label="دندي عنوان"
            dense
            filled
          />
          <q-input
            v-model="formModel.department"
            label="مربوط امریت / مدیریت *"
            dense
            :error="formModel.Validation.department"
            hide-bottom-space
            filled
          />
          <q-input v-model="formModel.position" label="دندي بست" dense filled />
          <q-input v-model="formModel.salary" label=" معاش" dense filled />
          <q-select
            v-model="formModel.contract_type"
            label="دندي ډول"
            dense
            filled
            :options="['قراردادي', 'حق الزحمه', 'رسمي']"
          />
          <q-input
            v-model="formModel.job_start_date"
            label="دندي شروع تاریخ"
            dense
            filled
            mask="date"
            :rules="['date']"
          >
            <template v-slot:append>
              <q-icon name="event" class="cursor-pointer">
                <q-popup-proxy
                  cover
                  transition-show="scale"
                  transition-hide="scale"
                >
                  <q-date calendar="persian" v-model="formModel.job_start_date">
                    <div class="row items-center justify-end">
                      <q-btn v-close-popup label="Close" color="primary" flat />
                    </div>
                  </q-date>
                </q-popup-proxy>
              </q-icon>
            </template>
          </q-input>
        </q-card-section>

        <q-separator vertical />

        <q-card-section class="col-3 q-gutter-y-md">
          <div class="text-subtitle2">ټولنیزي اړیکي</div>
          <q-input
            v-model="formModel.mobile"
            mask="phone"
            label="Mobile No."
            outlined
            dense
            dir="ltr"
          >
            <template v-slot:prepend>
              <q-icon name="call" />
            </template>
          </q-input>
          <q-input
            v-model="formModel.facebook"
            label="Facebook Account"
            outlined
            dense
          >
            <template v-slot:prepend>
              <q-icon name="facebook" />
            </template>
          </q-input>
          <q-input
            v-model="formModel.whatsapp"
            label="Whatsapp Number"
            outlined
            mask="phone"
            dense
            dir="ltr"
          >
            <template v-slot:prepend>
              <q-icon name="fa-brands fa-whatsapp" />
            </template>
          </q-input>
          <q-input
            v-model="formModel.twitter"
            label="Twitter  Account"
            outlined
            dense
          >
            <template v-slot:prepend>
              <q-icon name="fa-brands fa-x-twitter" />
            </template>
          </q-input>
          <q-input
            v-model="formModel.email"
            label="Gmail Account"
            outlined
            dense
          >
            <template v-slot:prepend>
              <q-icon name="email" />
            </template>
          </q-input>
          <q-input
            v-model="formModel.youtube"
            label="Youtube  Channel"
            outlined
            dense
          >
            <template v-slot:prepend>
              <q-icon name="fa-brands fa-youtube" />
            </template>
          </q-input>
        </q-card-section>
        <q-separator vertical />
        <q-card-section class="col-3 q-gutter-y-md">
          <div class="text-subtitle2">تعلیمي کچه</div>
          <q-input
            v-model="formModel.edu_description"
            label="عنوان "
            dense
            filled
          />
          <q-input
            v-model="formModel.edu_level"
            label="د زده کړي کچه "
            dense
            filled
          />
          <q-input
            v-model="formModel.edu_field_of_study"
            label="تعلیم نوعیت  / پوهنځي"
            dense
            filled
          />
          <q-input
            v-model="formModel.edu_start_date"
            label="شروع تاریخ "
            dense
            filled
            mask="date"
            :rules="['date']"
          >
            <template v-slot:append>
              <q-icon name="event" class="cursor-pointer">
                <q-popup-proxy
                  cover
                  transition-show="scale"
                  transition-hide="scale"
                >
                  <q-date calendar="persian" v-model="formModel.edu_start_date">
                    <div class="row items-center justify-end">
                      <q-btn v-close-popup label="Close" color="primary" flat />
                    </div>
                  </q-date>
                </q-popup-proxy>
              </q-icon>
            </template>
          </q-input>
          <q-input
            v-model="formModel.edu_end_date"
            label="ختم تاریخ "
            dense
            filled
            mask="date"
            :rules="['date']"
          >
            <template v-slot:append>
              <q-icon name="event" class="cursor-pointer">
                <q-popup-proxy
                  cover
                  transition-show="scale"
                  transition-hide="scale"
                >
                  <q-date calendar="persian" v-model="formModel.edu_end_date">
                    <div class="row items-center justify-end">
                      <q-btn v-close-popup label="Close" color="primary" flat />
                    </div>
                  </q-date>
                </q-popup-proxy>
              </q-icon>
            </template>
          </q-input>
        </q-card-section>
        <q-separator vertical />
        <q-card-section class="col-3">
          <q-uploader
            label="اړوند اسناد"
            multiple
            style="max-height: 55dvh"
            class="full-width"
            v-model="formModel.attachements"
            @added="onUpload"
            ref="fileUploaderRef"
          />
        </q-card-section>
      </q-card-section>
      <q-separator />
      <q-card-actions>
        <q-btn
          label="ثبت "
          @click="submitData"
          color="primary"
          style="width: 200px"
          icon="save"
          :loading="storeLoading"
        />
        <q-btn
          label="پاکول "
          @click="clearForm"
          style="width: 200px"
          icon="refresh"
        />
        <q-banner
          dense
          inline-actions
          rounded
          v-show="formModel.is_update == true"
          class="bg-orange text-weight-bold q-ml-xl text-white"
        >
          د کارمند د معلوماتو تغیر کول
        </q-banner>
      </q-card-actions>
    </q-card>
  </q-page>
</template>
