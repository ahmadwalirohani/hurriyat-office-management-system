<template>
  <q-page padding>
    <div class="row q-col-gutter-x-md">
      <div class="col-7">
        <q-card
          :style="
            $q.screen.gt.xs
              ? { height: $q.screen.height - 100 + 'px' }
              : { height: 'fit-content' }
          "
        >
          <q-card-section style="height: 86dvh">
            <q-table
              class="sticky-table"
              flat
              :rows="Rows"
              :columns="Columns"
              row-key="id"
              :filter="reportModel.filter"
              selection="single"
              :pagination="pagination"
              v-model:selected="reportModel.selectedEmployee"
              @update:selected="onEmployeeSelected"
            >
              <template #top>
                <div class="text-h6">ټول کارمندان</div>
                <q-space />
                <q-input
                  flat
                  dense
                  label="پلټنه "
                  v-model="reportModel.filter"
                />
              </template>
              <template #body-cell-mobile="{ row }">
                <q-td dir="ltr">
                  {{ row.mobile }}
                </q-td>
              </template>
              <template #body-cell-status="{ row }">
                <q-td>
                  <q-badge
                    :label="row.status == 1 ? 'فعال' : 'منفک'"
                    color="green"
                    class="text-subtitle2"
                  />
                </q-td>
              </template>
            </q-table>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-5">
        <q-card
          :style="
            $q.screen.gt.xs
              ? { height: $q.screen.height - 100 + 'px' }
              : { height: 'fit-content' }
          "
        >
          <q-card-section style="height: 83dvh">
            <q-card class="my-card" flat bordered>
              <q-card-section horizontal>
                <q-card-section style="display: flex" class="col-7 q-pr-none">
                  <div>
                    <q-img
                      :src=" (reportModel.selectedEmployee[0] as any)?.image || unkhown"
                      style="width: 180px; height: 180px"
                      class="col-5"
                    />
                  </div>
                  <div class="q-ml-lg">
                    <div class="text-h6 my-font">
                      {{ (reportModel.selectedEmployee[0] as any)?.name }}
                    </div>
                    <div class="text-subtitle1 text-grey my-font">
                      {{
                        (reportModel.selectedEmployee[0] as any)?.father_name
                      }}
                    </div>
                    <q-separator />
                    <div class="text-subtitle1 my-font">
                      {{ (reportModel.selectedEmployee[0] as any)?.job_title }}
                    </div>
                    <div class="text-subtitle2 text-grey-8 my-font">
                      {{ (reportModel.selectedEmployee[0] as any)?.department }}
                    </div>

                    <q-badge
                      :label="resolveStatus((reportModel.selectedEmployee[0] as any)?.status)"
                      class="text-subtitle1 text-center my-font q-mt-lg full-width"
                      color="green"
                      outline
                    />
                  </div>
                </q-card-section>

                <q-separator vertical />

                <q-card-section class="col-5">
                  <q-list bordered style="width: 100%">
                    <q-item dense clickable v-ripple>
                      <q-item-section avatar>
                        <q-avatar
                          size="md"
                          color="black"
                          text-color="white"
                          icon="phone"
                        />
                      </q-item-section>

                      <q-item-section class="text-weight-bold" dir="ltr">
                        {{ (reportModel.selectedEmployee[0] as any)?.mobile }}
                      </q-item-section>
                    </q-item>
                    <q-item dense clickable v-ripple>
                      <q-item-section avatar>
                        <q-avatar size="md">
                          <q-img :src="facebook" />
                        </q-avatar>
                      </q-item-section>

                      <q-item-section class="text-weight-bold" dir="ltr">
                        {{ (reportModel.selectedEmployee[0] as any)?.facebook }}
                      </q-item-section>
                    </q-item>
                    <q-item dense clickable v-ripple>
                      <q-item-section avatar>
                        <q-avatar size="md">
                          <q-img :src="whatsapp" />
                        </q-avatar>
                      </q-item-section>

                      <q-item-section class="text-weight-bold" dir="ltr">
                        {{ (reportModel.selectedEmployee[0] as any)?.whatsapp }}
                      </q-item-section>
                    </q-item>
                    <q-item dense clickable v-ripple>
                      <q-item-section avatar>
                        <q-avatar size="md">
                          <q-img :src="twitter" />
                        </q-avatar>
                      </q-item-section>

                      <q-item-section class="text-weight-bold" dir="ltr">
                        {{ (reportModel.selectedEmployee[0] as any)?.twitter }}
                      </q-item-section>
                    </q-item>
                    <q-item dense clickable v-ripple>
                      <q-item-section avatar>
                        <q-avatar size="md">
                          <q-img :src="gmail" />
                        </q-avatar>
                      </q-item-section>

                      <q-item-section class="text-weight-bold" dir="ltr">
                        {{ (reportModel.selectedEmployee[0] as any)?.email }}
                      </q-item-section>
                    </q-item>
                  </q-list>
                </q-card-section>
              </q-card-section>

              <q-separator />

              <q-card-section horizontal style="height: 5۶dvh">
                <div style="width: 100%">
                  <q-tabs
                    inline-label
                    active-bg-color="secondary"
                    dense
                    v-model="activeTab"
                  >
                    <q-tab
                      name="info"
                      icon="info"
                      label="د کارمند اضافه معلومات "
                    />
                    <q-tab
                      name="report"
                      icon="bar_chart"
                      label="د حاضري راپور "
                    />
                    <q-tab name="items" icon="bar_chart" label="تسلیم اجناس" />
                  </q-tabs>
                  <q-tab-panels v-model="activeTab">
                    <q-tab-panel name="info">
                      <div class="row q-col-gutter-x-sm q-col-gutter-y-sm">
                        <div class="col-6">
                          <q-markup-table dense bordered flat>
                            <thead>
                              <tr>
                                <th colspan="2">شخصي معلومات</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <th>د نیکه نوم:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.grand_fa_name
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>اصلي سکونت:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.original_address
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>فعلي سکونت:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.current_address
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>پیدایښت کال:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.dob
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>ویني ګروپ</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.blood_group
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>تذکره شمیره:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.national_id
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>قومیت:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.nationality
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>جهادي تړاو:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.militery_status
                                  }}
                                </td>
                              </tr>
                            </tbody>
                          </q-markup-table>
                        </div>
                        <div class="col-6">
                          <q-markup-table dense bordered flat>
                            <thead>
                              <tr>
                                <th colspan="2">دندي معلومات</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <th>د دندي عنوان:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.job_title
                                  }}
                                </td>
                              </tr>

                              <tr>
                                <th>مربوط:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.department
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>دندي بست:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.position
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>معاش:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.salary
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>د دندي ډول:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.contract_type
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>د شروع نیټه:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.job_start_date
                                  }}
                                </td>
                              </tr>
                            </tbody>
                          </q-markup-table>
                        </div>
                        <div class="col-7">
                          <q-markup-table dense bordered flat>
                            <thead>
                              <tr>
                                <th colspan="2">تحصیلي کچه</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <th>عنوان:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.edu_desciption
                                  }}
                                </td>
                              </tr>

                              <tr>
                                <th>د زده کړي کچه:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.edu_level
                                  }}
                                </td>
                              </tr>

                              <tr>
                                <th>تعلیم نوعیت / پوهنځي:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.edu_field_of_study
                                  }}
                                </td>
                              </tr>

                              <tr>
                                <th>د شروع نیټه:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.edu_start_date
                                  }}
                                </td>
                              </tr>
                              <tr>
                                <th>د ختم نیټه:</th>
                                <td>
                                  {{
                                    (reportModel.selectedEmployee[0] as any)
                                      ?.edu_end_date
                                  }}
                                </td>
                              </tr>
                            </tbody>
                          </q-markup-table>
                        </div>
                        <div class="col-5">
                          <div class="text-h6 text-grey-7 my-font">
                            د ننی میاشتي د حاضري راپور
                          </div>
                          <div style="display: flex">
                            <div>
                              <q-circular-progress
                                show-value
                                class="text-light-blue q-mt-lg q-ml-sm"
                                :value=" Math.floor(
                                  (((reportModel.selectedEmployee[0] as any)
                                    ?.presented || 0) *
                                    100) /
                                    30
                                )"
                                size="50px"
                                color="light-blue"
                                :thickness="0.35"
                                track-color="grey-3"
                                title="حاضر"
                              >
                                {{
                                  Math.floor(
                                    (((reportModel.selectedEmployee[0] as any)
                                      ?.presented || 0) *
                                      100) /
                                      30
                                  )
                                }}%
                              </q-circular-progress>
                              <center>
                                &nbsp;&nbsp;<b class="text-light-blue">{{
                                  (reportModel.selectedEmployee[0] as any)
                                    ?.presented || 0
                                }}</b>
                              </center>
                            </div>

                            <div>
                              <q-circular-progress
                                show-value
                                class="text-red q-mt-lg q-ml-sm"
                                :value="Math.floor(
                                  (((reportModel.selectedEmployee[0] as any)
                                    ?.absented || 0) *
                                    100) /
                                    30
                                )"
                                size="50px"
                                color="red"
                                :thickness="0.35"
                                track-color="grey-3"
                                title="غیر حاضر"
                              >
                                {{
                                  Math.floor(
                                    (((reportModel.selectedEmployee[0] as any)
                                      ?.absented || 0) *
                                      100) /
                                      30
                                  )
                                }}%
                              </q-circular-progress>
                              <center>
                                &nbsp;&nbsp;<b class="text-red">{{
                                  (reportModel.selectedEmployee[0] as any)
                                    ?.absented || 0
                                }}</b>
                              </center>
                            </div>

                            <div>
                              <q-circular-progress
                                show-value
                                class="text-orange q-mt-lg q-ml-sm"
                                :value=" Math.floor(
                                  (((reportModel.selectedEmployee[0] as any)
                                    ?.late_come || 0) *
                                    100) /
                                    30
                                )"
                                size="50px"
                                color="orange"
                                :thickness="0.35"
                                track-color="grey-3"
                                title="ناوخته امضا"
                              >
                                {{
                                  Math.floor(
                                    (((reportModel.selectedEmployee[0] as any)
                                      ?.late_come || 0) *
                                      100) /
                                      30
                                  )
                                }}%
                              </q-circular-progress>
                              <center>
                                &nbsp;&nbsp;<b class="text-orange">{{
                                  (reportModel.selectedEmployee[0] as any)
                                    ?.late_come || 0
                                }}</b>
                              </center>
                            </div>
                            <div>
                              <q-circular-progress
                                show-value
                                class="text-green q-mt-lg q-ml-sm"
                                :value="Math.floor(
                                  (((reportModel.selectedEmployee[0] as any)
                                    ?.left || 0) *
                                    100) /
                                    30
                                )"
                                size="50px"
                                color="green"
                                :thickness="0.35"
                                track-color="grey-3"
                                title="رخصت"
                              >
                                {{
                                  Math.floor(
                                    (((reportModel.selectedEmployee[0] as any)
                                      ?.left || 0) *
                                      100) /
                                      30
                                  )
                                }}%
                              </q-circular-progress>
                              <center>
                                &nbsp;&nbsp;<b class="text-green">{{
                                  (reportModel.selectedEmployee[0] as any)
                                    ?.left || 0
                                }}</b>
                              </center>
                            </div>
                          </div>
                        </div>
                      </div>
                    </q-tab-panel>
                    <q-tab-panel name="report">
                      <div class="row q-col-gutter-x-md q-col-gutter-y-md">
                        <div class="col-4">
                          <q-select
                            v-model="formModel.status"
                            dense
                            outlined
                            :options="[
                              'حاضر',
                              'غیر حاضر',
                              'ناوخته امضا',
                              'رخصت',
                            ]"
                            label="حالت انتخاب"
                          />
                        </div>
                        <div class="col-3">
                          <q-select
                            v-model="formModel.day"
                            dense
                            outlined
                            :options="[
                              'شنبه',
                              'یکشنبه',
                              'دوشنبه',
                              'سه شنبه',
                              'چهار شنبه',
                              'پنجشنبه',
                            ]"
                            label=" ورځ"
                          />
                        </div>
                        <div class="col-3">
                          <q-input
                            label=" تاریخ "
                            v-model="formModel.date"
                            hide-bottom-space
                            dense
                            outlined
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
                                  <q-date
                                    calendar="persian"
                                    v-model="formModel.date"
                                  >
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
                        <div class="col-1">
                          <q-btn
                            @click="submitForm"
                            icon="save"
                            :loading="formModel.loading"
                            :disable="
                              formModel.status == null ||
                              reportModel.selectedEmployee.length == 0
                            "
                            color="primary"
                          />
                        </div>
                        <div class="col-12" style="height: 45dvh">
                          <q-table
                            class="sticky-table"
                            flat
                            dense
                            :rows="rows"
                            :columns="columns"
                            row-key="id"
                          >
                            <template #body-cell-actions="{ row }">
                              <q-td>
                                <q-btn
                                  size="sm"
                                  dense
                                  flat
                                  icon="delete"
                                  @click="deleteAttendance(row)"
                                  :loading="row.loading"
                                />
                              </q-td>
                            </template>
                          </q-table>
                        </div>
                      </div>
                    </q-tab-panel>
                    <q-tab-panel name="items">
                      <div class="row q-col-gutter-x-md q-col-gutter-y-md">
                        <div class="col-12" style="height: 45dvh">
                          <q-table
                            class="sticky-table"
                            flat
                            dense
                            :rows="dedicatedItems"
                            :columns="dColumns"
                            row-key="id"
                          />
                        </div>
                      </div>
                    </q-tab-panel>
                  </q-tab-panels>
                </div>
              </q-card-section>
            </q-card>
          </q-card-section>
          <q-separator />
          <q-card-actions>
            <q-btn
              :disable="!reportModel.selectedEmployee.length"
              label="تغیر کول"
              icon="edit"
              @click="editEmployee"
            />
            <q-btn
              label="ډیلیټ کول"
              :loading="reportModel.dLoading"
              icon="delete"
              @click="deleteEmployee"
              :disable="!reportModel.selectedEmployee.length"
            />
            <q-btn
              :disable="!reportModel.selectedEmployee.length"
              label=" د اسنادو ثبت"
              icon="download"
            >
              <q-menu>
                <q-card style="height: 50dvh">
                  <q-card-section>
                    <div class="text-h6">د کارمند اړوند اسناد</div>
                  </q-card-section>
                  <q-separator />
                  <q-card-section>
                    <q-list bordered>
                      <q-item
                        v-for="(file,i) in (reportModel.selectedEmployee[0] as any)?.attachments"
                        :key="i"
                        clickable
                        v-ripple
                        @click="downloadDocuments(file)"
                      >
                        <q-item-section>{{
                          file.substring(file.lastIndexOf('/') + 1)
                        }}</q-item-section>
                        <q-item-section avatar>
                          <q-avatar
                            icon="folder"
                            color="primary"
                            text-color="white"
                          />
                        </q-item-section>
                      </q-item>
                    </q-list>
                  </q-card-section>
                </q-card>
              </q-menu>
            </q-btn>
          </q-card-actions>
        </q-card>
      </div>
    </div>
  </q-page>
</template>
<script setup lang="ts">
import { AxiosError, AxiosResponse } from 'axios';
import { useQuasar } from 'quasar';
import { api } from 'src/boot/axios';
import unkhown from '../assets/unkhown.jpg';
import whatsapp from '../assets/whatsapp.png';
import facebook from '../assets/facebook.png';
import twitter from '../assets/twitter.png';
import gmail from '../assets/gmail.png';
//import youtube from '../assets/youtube.png';
import jMoment from 'moment-jalaali';

import { onBeforeMount, reactive, Ref, ref } from 'vue';
import { useRouter } from 'vue-router';

const pagination = { rowsPerPage: 50 };
const $q = useQuasar();
const router = useRouter();
const activeTab: Ref<string> = ref('info');
const rows: Ref<Array<any>> = ref([]);
const dedicatedItems: Ref<Array<any>> = ref([]);

const reportModel = reactive({
  filter: '',
  selectedEmployee: [],
  dLoading: false,
});

const Columns = [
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
    label: 'نوم او تخلص',
    field: 'name',
    sortable: true,
  },
  {
    name: 'father_name',
    align: 'center',
    label: ' پلار نوم',
    field: 'father_name',
    sortable: true,
  },
  { name: 'job_title', label: 'وظیفه', field: 'job_title' },
  { name: 'department', label: 'مربوط', field: 'department' },
  { name: 'mobile', label: 'موبایل شمیره', field: 'mobile' },
  { name: 'status', label: 'حالت', field: 'status' },
] as any;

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
    name: 'status',
    align: 'center',
    label: 'حالت',
    field: 'status',
    sortable: true,
  },
  {
    name: 'day',
    align: 'center',
    label: ' ورځ',
    field: 'day',
    sortable: true,
  },
  {
    name: 'date',
    label: 'تاریخ',
    field: (row: any) =>
      jMoment(new Date(row.created_at)).format('jYYYY/jMM/jDD'),
  },
  { name: 'user', label: 'یوزر', field: (row: any) => row.user.name },
] as any;

const dColumns = [
  {
    name: 'id',
    required: true,
    label: 'No.',
    align: 'left',
    field: (row: any) => row.id,
    format: (val: any) => `${val}`,
    sortable: true,
  },
  {
    name: 'item',
    align: 'center',
    label: 'جنس',
    field: (row: any) => row.item.name,
    sortable: true,
  },
  {
    name: 'quantity',
    align: 'center',
    label: ' تعداد',
    field: 'quantity',
    sortable: true,
  },
  {
    name: 'date',
    label: 'تاریخ',
    field: (row: any) =>
      jMoment(new Date(row.created_at)).format('jYYYY/jMM/jDD'),
  },
  { name: 'user', label: 'یوزر', field: (row: any) => row.user.name },
] as any;

const formModel = reactive({
  status: null,
  day: null as any,
  date: jMoment(new Date()).format('jYYYY/jMM/jDD') as string,
  loading: false,
  is_update: false,
  id: 0,
});

const Rows: Ref<Array<any>> = ref([]);

onBeforeMount(async () => {
  api.get('/employee').then((Response: AxiosResponse<Array<any>>) => {
    Rows.value = Response.data;
  });

  var d = new Intl.DateTimeFormat('fa-IR', {
    dateStyle: 'full',
    timeStyle: 'long',
  }).format(new Date());
  formModel.day = d.substring(d.indexOf('ساعت'), d.indexOf(',') + 1).trim();
});

const resolveStatus = (status: number): string => {
  return {
    1: 'فعال',
    0: 'منفک',
    2: '',
  }[status] as string;
};

const submitForm = () => {
  formModel.loading = true;
  api
    .put('/employee/' + (reportModel.selectedEmployee[0] as any)?.id, {
      ...formModel,
      date: formModel.date.replaceAll('/', '-'),
    })
    .then((Response: AxiosResponse<Array<any>>) => {
      $q.notify({
        message: 'عملیه په بریا سره ترسره سول',
        color: 'green',
      });

      rows.value = Response.data;

      formModel.status = null;
      var d = new Intl.DateTimeFormat('fa-IR', {
        dateStyle: 'full',
        timeStyle: 'long',
      }).format(new Date());
      formModel.day = d.substring(d.indexOf('ساعت'), d.indexOf(',') + 1).trim();
      formModel.date = jMoment(new Date()).format('jYYYY/jMM/jDD') as string;
      formModel.loading = false;
      formModel.is_update = false;
      formModel.id = 0;
    })
    .catch((Error: AxiosError<any>) => {
      $q.notify({
        message: Error.response?.data.message,
        color: 'red',
      });
    })
    .finally(() => (formModel.loading = false));
};

const onEmployeeSelected = (emp: any) => {
  if (emp.length) {
    api
      .get('/employee/' + emp[0].id)
      .then((Response: AxiosResponse<Array<any>>) => {
        rows.value = Response.data;
      });

    dedicatedItems.value = emp[0].dedicated_items;
  } else {
    rows.value = [];
    dedicatedItems.value = [];
  }
};

const deleteAttendance = (row: any) => {
  row.loading = true;
  api
    .get(`/employee/${row.id}/edit`)
    .then((Response: AxiosResponse<Array<any>>) => {
      $q.notify({
        message: 'عملیه په بریا سره ترسره سول',
        color: 'green',
      });

      rows.value = Response.data;
    })
    .catch((Error: AxiosError<any>) => {
      $q.notify({
        message: Error.response?.data.message,
        color: 'red',
      });
    })
    .finally(() => (row.loading = false));
};

const deleteEmployee = () => {
  var confirm = window.confirm('Are sure to delete Employee');
  if (confirm) {
    reportModel.dLoading = true;
    api
      .delete(`/employee/${(reportModel.selectedEmployee[0] as any)?.id}`)
      .then((Response: AxiosResponse<Array<any>>) => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        reportModel.selectedEmployee = [];

        Rows.value = Response.data;
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (reportModel.dLoading = false));
  }
};

const downloadDocuments = (doc: any) => {
  // (
  //   (
  //     reportModel.selectedEmployee[0] as {
  //       attachments: any;
  //     }
  //   ).attachments as Array<string>
  // ).forEach((doc) => {
  doc = doc.substring(doc.lastIndexOf('/') + 1);

  fetch(`https://api.hurriyat.net/download/${doc}`)
    .then((response) => {
      // Check if the response is OK
      if (response.ok) {
        return response.blob(); // Get the file as a Blob
      } else {
        throw new Error('File not found');
      }
    })
    .then((blob) => {
      // Create a temporary link element
      const link = document.createElement('a');

      // Create an object URL for the Blob
      const url = URL.createObjectURL(blob);

      // Set the download attribute to specify the filename
      link.href = url;
      link.download = doc;

      // Append the link to the body (it needs to be in the DOM)
      document.body.appendChild(link);

      // Programmatically click the link to trigger the download
      link.click();

      // Clean up the DOM by removing the temporary link
      document.body.removeChild(link);

      // Revoke the object URL
      URL.revokeObjectURL(url);
    })
    .catch((error) => {
      console.error('Error downloading the file:', error);
    });
  // });
};

const editEmployee = () => {
  router.push('add-employee/' + 2);
  localStorage.setItem(
    'employee',
    JSON.stringify(reportModel.selectedEmployee[0])
  );
};
</script>
