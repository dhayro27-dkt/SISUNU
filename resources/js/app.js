import './bootstrap';

import { createApp } from "vue";
import { Notyf } from 'notyf';
import VueFeather from 'vue-feather';
import swal from 'sweetalert2';
import 'notyf/notyf.min.css';
import vSelect from 'vue-select';
import 'core-js/modules/es.parse-int.js';
import '../css/dropzone.min.css';
import { tooltip } from './components/directives/tooltip';
import CKEditor from '@ckeditor/ckeditor5-vue';

import PaginationComponent from "./components/partials/PaginationComponent.vue";
import HomeComponent from "./components/pages/dashboard/HomeComponent.vue";

import AuthorityComponent from "./components/pages/registers/AuthorityComponent.vue";
import PlaceComponent from "./components/pages/registers/PlaceComponent.vue";
import DocumentTypeComponent from "./components/pages/registers/DocumentTypeComponent.vue";
import CountryComponent from "./components/pages/registers/CountryComponent.vue";
import CompetenceModelComponent from "./components/pages/registers/CompetenceModelComponent.vue";
import CompetenceComponent from "./components/pages/registers/CompetenceComponent.vue";
import CurricularAreaComponent from "./components/pages/registers/CurricularAreaComponent.vue";
import CourseComponent from "./components/pages/registers/CourseComponent.vue";
import NationalityComponent from "./components/pages/registers/NationalityComponent.vue";
import ForeignLanguageComponent from "./components/pages/registers/ForeignLanguageComponent.vue";
import NativeLanguageComponent from "./components/pages/registers/NativeLanguageComponent.vue";
import DisabilityComponent from "./components/pages/registers/DisabilityComponent.vue";
import UbigeoComponent from "./components/pages/registers/UbigeoComponent.vue";
import SchoolComponent from "./components/pages/registers/SchoolComponent.vue";
import QuestionComponent from "./components/pages/registers/QuestionComponent.vue";
import AlternativeComponent from "./components/pages/registers/AlternativeComponent.vue";
import RequirementComponent from "./components/pages/registers/RequirementComponent.vue";
import PaymentTypeComponent from "./components/pages/registers/PaymentTypeComponent.vue";
import ModalityComponent from "./components/pages/registers/ModalityComponent.vue";
import ModalityRequirementComponent from "./components/pages/registers/ModalityRequirementComponent.vue";
import ModalityPaymentTypeComponent from "./components/pages/registers/ModalityPaymentTypeComponent.vue";
import AreaComponent from "./components/pages/registers/AreaComponent.vue";
import CareerComponent from "./components/pages/registers/CareerComponent.vue";
import HeadquarterComponent from "./components/pages/registers/HeadquarterComponent.vue";
import CareerHeadquarterComponent from "./components/pages/registers/CareerHeadquarterComponent.vue";
import AreaCourseComponent from "./components/pages/registers/AreaCourseComponent.vue";
import EvaluationFormulaComponent from "./components/pages/registers/EvaluationFormulaComponent.vue";
import EntranceCertificateComponent from "./components/pages/registers/EntranceCertificateComponent.vue";

import PaymentConceptComponent from "./components/pages/payments/PaymentConceptComponent.vue";
import AmountPaymentConceptComponent from "./components/pages/payments/AmountPaymentConceptComponent.vue";
import PaymentEntityComponent from "./components/pages/payments/PaymentEntityComponent.vue";
import AccountComponent from "./components/pages/payments/AccountComponent.vue";
import CollectionComponent from "./components/pages/payments/CollectionComponent.vue";
import DepositComponent from "./components/pages/payments/DepositComponent.vue";

import ProcessComponent from "./components/pages/opening/ProcessComponent.vue";
import ProcessVacancyComponent from "./components/pages/opening/ProcessVacancyComponent.vue";
import ProcessStatisticComponent from "./components/pages/opening/ProcessStatisticComponent.vue";
import ConvocatoryComponent from "./components/pages/opening/ConvocatoryComponent.vue";
import ConvocatorySettingsComponent from "./components/pages/opening/ConvocatorySettingsComponent.vue";
import ConvocatoryStatisticComponent from "./components/pages/opening/ConvocatoryStatisticComponent.vue";
import SimulacrumSettingsComponent from "./components/pages/opening/SimulacrumSettingsComponent.vue";

import CepreunuComponent from "./components/pages/opening/CepreunuComponent.vue";
import CepreunuBulkUploadComponent from "./components/pages/cepreunu/BulkUploadComponent.vue";
import CepreunuStatisticComponent from "./components/pages/cepreunu/StatisticComponent.vue";
import CepreunuApplicantComponent from "./components/pages/cepreunu/ApplicantComponent.vue";
import CepreunuApplicantShowComponent from "./components/pages/cepreunu/ApplicantShowComponent.vue";
import CepreunuApplicantEditComponent from "./components/pages/cepreunu/ApplicantEditComponent.vue";

import EnrollmentPostulantComponent from "./components/pages/enrollments/PostulantComponent.vue";
import EnrollmentPostulantShowComponent from "./components/pages/enrollments/PostulantShowComponent.vue";
import EnrollmentPostulantEditComponent from "./components/pages/enrollments/PostulantEditComponent.vue";
import EnrollmentPhotosComponent from "./components/pages/enrollments/PhotosComponent.vue";
import EnrollmentFilesComponent from "./components/pages/enrollments/FilesComponent.vue";
import FilesTotalComponent from "./components/pages/enrollments/FilesTotalComponent.vue";

import PreEnrollmentPostulantComponent from "./components/pages/preenrollments/PostulantComponent.vue";
import PreEnrollmentPostulantAttendComponent from "./components/pages/preenrollments/PostulantAttendComponent.vue";
import PreEnrollmentTotalComponent from "./components/pages/preenrollments/EnrollmentTotalComponent.vue";
// import PreEnrollmentPhotosComponent from "./components/pages/preenrollments/PhotosComponent.vue";
// import PreEnrollmentFilesComponent from "./components/pages/preenrollments/FilesComponent.vue";

import EnrollmentParticipantComponent from "./components/pages/simulacrum_enrollments/ParticipantComponent.vue";
import EnrollmentParticipantShowComponent from "./components/pages/simulacrum_enrollments/ParticipantShowComponent.vue";
import EnrollmentParticipantEditComponent from "./components/pages/simulacrum_enrollments/ParticipantEditComponent.vue";
// import EnrollmentPhotosComponent from "./components/pages/simulacrum_enrollments/PhotosComponent.vue";
// import EnrollmentFilesComponent from "./components/pages/simulacrum_enrollments/FilesComponent.vue";

import EnrollmentQueryMessageComponent from './components/pages/queries/MessageComponent.vue'

import EnrollmentSanctionedPersonComponent from './components/pages/enrollments/SanctionedPersonComponent.vue'

import SettingProfileComponent from "./components/pages/settings/ProfileComponent.vue";
import SettingUserComponent from "./components/pages/settings/UserComponent.vue";
import SettingUserStatisticComponent from "./components/pages/settings/UserStatisticComponent.vue";
import SettingUserRecordComponent from "./components/pages/settings/UserRecordComponent.vue";
import SettingRoleComponent from "./components/pages/settings/RoleComponent.vue";
import SettingBackupComponent from "./components/pages/settings/BackupComponent.vue";

import TasksJobComponent from "./components/pages/tasks/JobComponent.vue";

import EvaluationFileComponent from "./components/pages/evaluation/EvaluationFileComponent.vue";
import EvaluationFileManageComponent from "./components/pages/evaluation/EvaluationFileManageComponent.vue";

import EvaluationExamComponent from "./components/pages/evaluation/ExamComponent.vue";
import EvaluationExamManageComponent from "./components/pages/evaluation/ExamManageComponent.vue";

import EvaluationModalityComponent from "./components/pages/evaluation/ModalityComponent.vue";
import EvaluationModalityManageComponent from "./components/pages/evaluation/ModalityManageComponent.vue";

import EvaluationSimulacrumComponent from "./components/pages/evaluation/SimulacrumComponent.vue";
import EvaluationSimulacrumManageComponent from "./components/pages/evaluation/SimulacrumManageComponent.vue";

import EvaluationAssistControlComponent from "./components/pages/evaluation/EvaluationAssistControlComponent.vue";

import IncomingStudentComponent from "./components/pages/entering/IncomingStudentComponent.vue";
import InmediatelyBellowComponent from "./components/pages/entering/InmediatelyBellowComponent.vue";

import HistoricalApplicantComponent from "./components/pages/historical/ApplicantComponent.vue";
import HistoricalIncomingStudentComponent from "./components/pages/historical/IncomingStudentComponent.vue";
import StatisticApplicantEnteringComponent from "./components/pages/statistics/ApplicantsEnteringsComponent.vue";

const app = createApp({});
  window.Swal = swal;
  window.notyf = new Notyf({
    duration: 5000,
    position: {
      x: "right",
      y: "top"
    },
    types: [
      {
        type: "default",
        backgroundColor: "#3B7DDD",
        icon: {
          className: 'notyf__icon--success',
          tagName: 'i',
        }
      },
      {
        type: "success",
        backgroundColor: "#28a745",
        icon: {
          className: 'notyf__icon--success',
          tagName: 'i',
        }
      },
      {
        type: "warning",
        backgroundColor: "#ffc107",
        icon: {
          className: 'notyf__icon--error',
          tagName: 'i',
        }
      },
      {
        type: "danger",
        backgroundColor: "#dc3545",
        icon: {
          className: 'notyf__icon--error',
          tagName: 'i',
        }
      }
    ]
});

app.directive('tooltip', tooltip)
app.use(CKEditor);
// app.use(DropZone);

app.component('v-select', vSelect);
app.component(VueFeather.name, VueFeather);
app.component('pagination', PaginationComponent);
// app.component('DataTable', DataTable);
app.component('dashboard-home', HomeComponent);
app.component('registers-authorities', AuthorityComponent);
app.component('registers-document-types', DocumentTypeComponent);
app.component('registers-places', PlaceComponent);
app.component('registers-countries', CountryComponent);
app.component('registers-competence-models', CompetenceModelComponent);
app.component('registers-competences', CompetenceComponent);
app.component('registers-curricular-areas', CurricularAreaComponent);
app.component('registers-courses', CourseComponent);
app.component('registers-nationalities', NationalityComponent);
app.component('registers-foreign-languages', ForeignLanguageComponent);
app.component('registers-native-languages', NativeLanguageComponent);
app.component('registers-disabilities', DisabilityComponent);
app.component('registers-ubigeos', UbigeoComponent);
app.component('registers-schools', SchoolComponent);
app.component('registers-questions', QuestionComponent);
app.component('registers-alternatives', AlternativeComponent);
app.component('registers-requirements', RequirementComponent);
app.component('registers-payment-types', PaymentTypeComponent);
app.component('registers-modalities', ModalityComponent);
app.component('registers-modality-requirements', ModalityRequirementComponent);
app.component('registers-modality-payment-types', ModalityPaymentTypeComponent);
app.component('registers-areas', AreaComponent);
app.component('registers-areas-courses', AreaCourseComponent);
app.component('registers-careers', CareerComponent);
app.component('registers-headquarters', HeadquarterComponent);
app.component('registers-careers-headquarters', CareerHeadquarterComponent);
app.component('registers-evaluation-formulas', EvaluationFormulaComponent);
app.component('registers-entrance-certificates', EntranceCertificateComponent);

app.component('payments-payment-concepts', PaymentConceptComponent);
app.component('payments-amount-payment-concepts', AmountPaymentConceptComponent);
app.component('payments-payment-entities', PaymentEntityComponent);
app.component('payments-accounts', AccountComponent);
app.component('payments-collections', CollectionComponent);
app.component('payments-deposits', DepositComponent);

app.component('opening-processes', ProcessComponent);
app.component('opening-processes-vacancies', ProcessVacancyComponent);
app.component('opening-processes-statistics', ProcessStatisticComponent);
app.component('opening-convocatories', ConvocatoryComponent);
app.component('opening-convocatories-statistics', ConvocatoryStatisticComponent);
app.component('opening-convocatory-settings', ConvocatorySettingsComponent);
app.component('opening-cepreunu', CepreunuComponent);

app.component('cepreunu-bulk-upload', CepreunuBulkUploadComponent);
app.component('cepreunu-statistics', CepreunuStatisticComponent);
app.component('cepreunu-applicants', CepreunuApplicantComponent);
app.component('cepreunu-applicants-show', CepreunuApplicantShowComponent);
app.component('cepreunu-applicants-edit', CepreunuApplicantEditComponent);

app.component('opening-simulacrum-settings', SimulacrumSettingsComponent);

app.component('pre-enrollments-postulants', PreEnrollmentPostulantComponent);
app.component('pre-enrollments-postulants-attend', PreEnrollmentPostulantAttendComponent);
app.component('pre-enrollments-total-components', PreEnrollmentTotalComponent);

app.component('enrollments-postulants', EnrollmentPostulantComponent);
app.component('enrollments-postulants-show', EnrollmentPostulantShowComponent);
app.component('enrollments-postulants-edit', EnrollmentPostulantEditComponent);
app.component('enrollments-photos', EnrollmentPhotosComponent);
app.component('enrollments-files', EnrollmentFilesComponent);
app.component('files-total-components', FilesTotalComponent);

app.component('simulacrum-enrollments-participants', EnrollmentParticipantComponent);
app.component('enrollments-participants-show', EnrollmentParticipantShowComponent);
app.component('simulacrum-enrollments-participants-edit', EnrollmentParticipantEditComponent);

app.component('enrollments-queries-messages', EnrollmentQueryMessageComponent);

app.component('enrollments-sanctioned-people', EnrollmentSanctionedPersonComponent);

app.component('settings-profile', SettingProfileComponent);
app.component('settings-users', SettingUserComponent);
app.component('settings-users-statistics', SettingUserStatisticComponent);
app.component('settings-users-records', SettingUserRecordComponent);
app.component('settings-roles', SettingRoleComponent);
app.component('settings-backups', SettingBackupComponent);

app.component('tasks-jobs-component', TasksJobComponent);

app.component('evaluation-files-index', EvaluationFileComponent);
app.component('evaluation-files-manage', EvaluationFileManageComponent);

app.component('evaluation-exams-index', EvaluationExamComponent);
app.component('evaluation-exams-manage', EvaluationExamManageComponent);

app.component('evaluation-modalities', EvaluationModalityComponent);
app.component('evaluation-modalities-manage', EvaluationModalityManageComponent);

app.component('evaluation-simulacrums', EvaluationSimulacrumComponent);
app.component('evaluation-simulacrums-manage', EvaluationSimulacrumManageComponent);

app.component('evaluation-assist-control', EvaluationAssistControlComponent);

app.component('incoming-students', IncomingStudentComponent);
app.component('inmediately-bellow', InmediatelyBellowComponent);

app.component('historical-applicants', HistoricalApplicantComponent);
app.component('historical-incoming-students', HistoricalIncomingStudentComponent);
app.component('statistics-applicants-enterings', StatisticApplicantEnteringComponent);

app.mount('#app');
