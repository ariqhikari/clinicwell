<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Transaction\AdditionalCheckup;
use App\Models\Transaction\Appointment;
use App\Models\Transaction\Childbed;
use App\Models\Transaction\Childbirth;
use App\Models\Transaction\FamilyPlanning;
use App\Models\Transaction\FifthChildbirth;
use App\Models\Transaction\FirstChildbirth;
use App\Models\Transaction\FourthChildbirth;
use App\Models\Transaction\GeneralMedicalCheckup;
use App\Models\Transaction\HomeCare;
use App\Models\Transaction\Immunization;
use App\Models\Transaction\LabResult;
use App\Models\Transaction\MedicalCheckup;
use App\Models\Transaction\MedicalTreatment;
use App\Models\Transaction\NewBorn;
use App\Models\Transaction\Odontogram;
use App\Models\Transaction\PregnancyTest;
use App\Models\Transaction\Prescription;
use App\Models\Transaction\SecondChildbirth;
use App\Models\Transaction\ThirdChildbirth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;

class MedicalCheckupService
{
    public $appointment;
    public $medicalCheckup;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function storeMedicalCheckup(Request $request)
    {
        $this->medicalCheckup = MedicalCheckup::updateOrCreate(
            [
                'appointment_id' => $this->appointment->id,
            ],
            [
                'appointment_id' => $this->appointment->id,
                'allergy_history' => $request->allergy_history ?? null,
                'complaint' => $request->complaint ?? null,
                'current_medical_history' => $request->current_medical_history ?? null,
                'past_medical_history' => $request->past_medical_history ?? null,
                'family_medical_history' => $request->family_medical_history ?? null,
                'consciousness' => $request->consciousness ?? null,
                'tension' => $request->tension ?? null,
                'pulse' => $request->pulse ?? null,
                'respiratory_rate' => $request->respiratory_rate ?? null,
                'temperature' => $request->temperature ?? null,
                'gcs' => $request->gcs ?? null,
                'vital_sign' => $request->vital_sign ?? null,
                'tardive_dyskinesia' => $request->tardive_dyskinesia ?? null,
                'thoracic_vertebrae' => $request->thoracic_vertebrae ?? null,
                'nucleus' => $request->nucleus ?? null,
                'note' => $request->note ?? null,
            ]
        );

        return $this->medicalCheckup;
    }

    public function storeGeneralCheckup(Request $request)
    {
        GeneralMedicalCheckup::create(
            [
                'medical_checkup_id'                => $this->medicalCheckup->id,
            ],
            [
                'medical_checkup_id'                => $this->medicalCheckup->id,
                'header_symmetry'                   => $request->header_symmetry ?? null,
                'header_anemia'                     => $request->header_anemia ?? null,
                'header_light_reflex'               => $request->header_light_reflex ?? null,
                'header_pupil_diameter'             => $request->header_pupil_diameter ?? null,
                'header_lymph_gland'                => $request->header_lymph_gland ?? null,
                'thorax_inspection'                 => $request->thorax_inspection ?? null,
                'thorax_form'                       => $request->thorax_form ?? null,
                'thorax_deviation'                  => $request->thorax_deviation ?? null,
                'thorax_retraction'                 => $request->thorax_retraction ?? null,
                'thorax_mass'                       => $request->thorax_mass ?? null,
                'palpasi_fremitus'                  => $request->palpasi_fremitus ?? null,
                'palpasi_ictus_cordis'              => $request->palpasi_ictus_cordis ?? null,
                'palpasi_thrills'                   => $request->palpasi_thrills ?? null,
                'palpasi_hepatomegali'              => $request->palpasi_hepatomegali ?? null,
                'palpasi_splenomegali'              => $request->palpasi_splenomegali ?? null,
                'palpasi_mass'                      => $request->palpasi_mass ?? null,
                'palpasi_painful'                   => $request->palpasi_painful ?? null,
                'palpasi_pain_description'          => $request->palpasi_pain_description ?? null,
                'perkusi_sonor'                     => $request->perkusi_sonor ?? null,
                'perkusi_ascites'                   => $request->perkusi_ascites ?? null,
                'auskultasi_lung'                   => $request->auskultasi_lung ?? null,
                'auskultasi_heart'                  => $request->auskultasi_heart ?? null,
                'auskultasi_bowel'                  => $request->auskultasi_bowel ?? null,
                'abdomen_inspection'                => $request->abdomen_inspection ?? null,
                'abdomen_symmetry'                  => $request->abdomen_symmetry ?? null,
                'abdomen_inflammation'              => $request->abdomen_inflammation ?? null,
                'abdomen_mass'                      => $request->abdomen_mass ?? null,
                'abdomen_striae'                    => $request->abdomen_striae ?? null,
                'abdomen_sicatrices'                => $request->abdomen_sicatrices ?? null,
                'ekstremitas_symmetry'              => $request->ekstremitas_symmetry ?? null,
                'ekstremitas_disorders'             => $request->ekstremitas_disorders ?? null,
                'ekstremitas_clubbing_fingers'      => $request->ekstremitas_clubbing_fingers ?? null,
                'ekstremitas_inflammation'          => $request->ekstremitas_inflammation ?? null,
                'ekstremitas_motor'                 => $request->ekstremitas_motor ?? null,
                'ekstremitas_sensory'               => $request->ekstremitas_sensory ?? null,
                'ekstremitas_physiological_reflex'  => $request->ekstremitas_physiological_reflex ?? null,
                'ekstremitas_pathological_reflex'   => $request->ekstremitas_pathological_reflex ?? null,
                'localist'                          => $request->localist ?? null,
            ]
        );

        $this->storeMedicalTreatments($request->treatments);
        $this->storePrescriptions($request->prescriptions);
        $this->storeAdditionalCheckup($request);
        $this->storeLabResults($request);
        $this->updateAppointmentStatus();
    }

    public function storeDentistCheckup(Request $request)
    {
        Odontogram::updateOrCreate(
            [
                'medical_checkup_id'        => $this->medicalCheckup->id,
            ],
            [
                'medical_checkup_id'        => $this->medicalCheckup->id,
                'occlusi_option'            => $request->occlusi_option ?? null,
                'occlusi_value'             => $request->occlusi_value ?? null,
                'torus_palatinus_option'    => $request->torus_palatinus_option ?? null,
                'torus_palatinus_value'     => $request->torus_palatinus_value ?? null,
                'torus_mandibularis_option' => $request->torus_mandibularis_option ?? null,
                'torus_mandibularis_value'  => $request->torus_mandibularis_value ?? null,
                'palatum_option'            => $request->palatum_option ?? null,
                'palatum_value'             => $request->palatum_value ?? null,
                'diastema_option'           => $request->diastema_option ?? null,
                'diastema_value'            => $request->diastema_value ?? null,
                'anomaly_option'            => $request->anomaly_option ?? null,
                'anomaly_value'             => $request->anomaly_value ?? null,
                'others'                    => $request->others ?? null,
            ]
        );

        $this->storeMedicalTreatments($request->treatments);
        $this->storePrescriptions($request->prescriptions);
        $this->updateAppointmentStatus();
    }

    public function storeHomecareCheckup(Request $request)
    {
        HomeCare::updateOrCreate(
            [
                'medical_checkup_id'        => $this->medicalCheckup->id,
            ],
            [
                'medical_checkup_id'        => $this->medicalCheckup->id,
                'assessment_date'           => $request->assessment_date ?? null,
                'oxygen_saturation'         => $request->oxygen_saturation ?? null,
                'respiratory_system'        => $request->respiratory_system ?? null,
                'digestive_system'          => $request->digestive_system ?? null,
                'cardiovascular_system'     => $request->cardiovascular_system ?? null,
                'neural_system'             => $request->neural_system ?? null,
                'musculoskeletal_system'    => $request->musculoskeletal_system ?? null,
                'integument_system'         => $request->integument_system ?? null,
                'endocrine_system'          => $request->endocrine_system ?? null,
                'urinary_system'            => $request->urinary_system ?? null,
                'sensory_system'            => $request->sensory_system ?? null,
                'reproduction_system'       => $request->reproduction_system ?? null,
            ]
        );

        $this->storeMedicalTreatments($request->treatments);
        $this->storePrescriptions($request->prescriptions);
        $this->updateAppointmentStatus();
    }

    public function storeMidwifeCheckup(Request $request)
    {
        switch ($this->appointment->midwife_type) {
            case 'Pemeriksaan Kehamilan':
                $this->storePregnancy($request);
                break;
            case 'Bayi Baru Lahir':
                $this->storeNewBornBaby($request);
                break;
            case 'Imunisasi Bayi Balita':
                $this->storeImmunization($request);
                break;
            case 'Pemeriksaan Keluarga Berencana':
                $this->storeFamilyPlan($request);
                break;
            case 'Persalinan':
                $this->storeChildbirth($request);
                break;
        }

        $this->storeMedicalTreatments($request->treatments ?? []);
        $this->updateAppointmentStatus();
    }

    public function storePrescriptions($prescriptions, $childbirthKey = null)
    {
        $medicines = [];
        $quantities = [];
        $deletedPrescriptions = [];

        if (isset($prescriptions) && is_array($prescriptions) && count($prescriptions) > 0) {
            $existingMedicines = [];

            foreach ($prescriptions as $value) {
                if ($value['medicine_id'] == null) {
                    continue;
                }

                if (in_array($value['medicine_id'], $existingMedicines)) {
                    throw new Exception('Data obat tidak boleh sama.');
                }

                $existingMedicines[] = $value['medicine_id'];

                $medicines[] = $value['medicine_id'];
                $quantities[] = intval($value['dosage']);

                if (isset($value['id'])) {
                    Prescription::query()
                        ->where('id', $value['id'])
                        ->update([
                            'medical_checkup_id' => $this->medicalCheckup->id,
                            'medicine_id' => $value['medicine_id'],
                            'dosage' => $value['dosage'],
                            'day' => $value['day'],
                            'time' => $value['time'],
                            'dose_interval' => $value['dose_interval'],
                            'comment' => $value['comment'],
                            'childbirth_key' => $childbirthKey
                        ]);
                } else {
                    Prescription::create([
                        'medical_checkup_id' => $this->medicalCheckup->id,
                        'medicine_id' => $value['medicine_id'],
                        'dosage' => $value['dosage'],
                        'day' => $value['day'],
                        'time' => $value['time'],
                        'dose_interval' => $value['dose_interval'],
                        'comment' => $value['comment'],
                        'childbirth_key' => $childbirthKey
                    ]);
                }
            }

            if ($this->medicalCheckup->transaction_id == null) {
                $response = (new PharmacyService)->createTransaction([
                    'code' => $this->appointment->code,
                    'pic' => Auth::user()->name,
                    'customer_name' => $this->appointment->patient->name,
                    'doctor_name' => $this->appointment->doctor->user->name,
                    'created_at' => Carbon::now()->format('Y-m-d'),
                    'medicines' => $medicines,
                    'quantities' => $quantities,
                ]);
            } else {
                $response = (new PharmacyService)->updateTransaction(
                    $this->medicalCheckup->transaction_id,
                    [
                        'code' => $this->appointment->code,
                        'pic' => Auth::user()->name,
                        'customer_name' => $this->appointment->patient->name,
                        'doctor_name' => $this->appointment->doctor->user->name,
                        'created_at' => Carbon::now()->format('Y-m-d'),
                        'medicines' => $medicines,
                        'quantities' => $quantities,
                    ]
                );
            }

            $json = $response->json();

            if ($json['success'] == false) {
                throw new Exception($json['message']);
            }

            if (isset($this->medicalCheckup) && $this->medicalCheckup->transaction_id == null) {
                $this->medicalCheckup->update([
                    'transaction_id' => $json['data']['id'],
                ]);
            }
        } else {
            if ($this->medicalCheckup->transaction_id != null) {
                $response = (new PharmacyService)->deleteTransaction(
                    $this->medicalCheckup->transaction_id,
                    [
                        'code' => $this->appointment->code
                    ]
                );


                $json = $response->json();

                if ($json['success'] == false) {
                    throw new Exception($json['message']);
                }

                if (isset($this->medicalCheckup)) {
                    $this->medicalCheckup->update([
                        'transaction_id' => null
                    ]);
                }
            }
        }

        // if (count($deletedPrescriptions) > 0) {
        //     Prescription::query()
        //         ->whereIn('id', $deletedPrescriptions)
        //         ->delete();
        // }
    }

    public function storeMedicalTreatments($treatments)
    {
        if (isset($treatments) && is_array($treatments) && count($treatments) > 0) {
            $existingTreatments = [];

            foreach ($treatments as $value) {
                if ($value['treatment_id'] == null) {
                    continue;
                }

                if (in_array($value['treatment_id'], $existingTreatments)) {
                    throw new Exception('Data tindakan tidak boleh sama.');
                }

                $existingTreatments[] = $value['treatment_id'];

                if (isset($value['id'])) {
                    MedicalTreatment::query()
                        ->where('id', $value['id'])
                        ->update([
                            'medical_checkup_id' => $this->medicalCheckup->id,
                            'treatment_id' => $value['treatment_id'],
                            'note' => $value['note']
                        ]);
                } else {
                    MedicalTreatment::create([
                        'medical_checkup_id' => $this->medicalCheckup->id,
                        'treatment_id' => $value['treatment_id'],
                        'note' => $value['note']
                    ]);
                }
            }
        }

        // if (count($this->deletedTreatments) > 0) {
        //     MedicalTreatment::query()
        //         ->whereIn('id', $this->deletedTreatments)
        //         ->delete();
        // }
    }

    protected function storeAdditionalCheckup(Request $request)
    {
        $additionalCheckup = null;

        if (
            isset($request->laboratory_examination)
            || isset($request->radiology_examination)
            || isset($request->differential_diagnosis)
            || isset($request->therapy)
        ) {
            $additionalCheckup = AdditionalCheckup::create([
                'medical_checkup_id' => $request->medicalCheckup->id,
                'laboratory_examination' => $request->laboratory_examination,
                'radiology_examination' => $request->radiology_examination,
                'differential_diagnosis' => $request->differential_diagnosis,
                'therapy' => $request->therapy,
            ]);
        }

        return $additionalCheckup;
    }

    public function storeLabResults(Request $request)
    {
        $labResults = [];
        $files = $request->file('lab_results');
        if (isset($files) && is_array($files) && count($files) > 0) {
            foreach ($request->lab_results as $value) {
                if (isset($value['file']) && is_file($value['file'])) {
                    $filename = $value['file']->store('public/lab_results');

                    $labResults[] = LabResult::create([
                        'medical_checkup_id' => $this->medicalCheckup->id,
                        'filename' => $filename,
                        'description' => $value['description']
                    ]);
                }
            }
        }

        return $labResults;
    }

    protected function storeNewBornBaby(Request $request)
    {
        $newbornBaby = NewBorn::query()
            ->where('medical_checkup_id', $this->medicalCheckup->id)
            ->first();

        if (isset($newbornBaby)) {
            // Update current born baby medical checkup
            $newbornBaby->update([
                'medical_checkup_id' => $this->medicalCheckup->id,
                'baby_name' => $request->baby_name ?? null,
                'baby_birth_date' => $request->baby_birth_date ?? null,
                'baby_birth_time' => $request->baby_birth_time ?? null,
                'childbirth_complications' => $request->childbirth_complications ?? null,
                'father_name' => $request->father_name ?? null,
                'address' => $request->address ?? null,
                'subjective' => $request->subjective ?? null,
                'date_of_service' => now()->format('Y-m-d'),
                'imd_status' => $request->imd_status ?? null,
                'weight' => $request->weight ?? null,
                'height' => $request->height ?? null,
                'head_circumference' => $request->head_circumference ?? null,
                'heart_rate' => $request->heart_rate ?? null,
                'head_caput' => $request->head_caput ?? null,
                'cephal_hematoma' => $request->cephal_hematoma ?? null,
                'fraktur' => $request->fraktur ?? null,
                'sianosis' => $request->sianosis ?? null,
                'genetalia' => $request->genetalia ?? null,
                'urination' => $request->urination ?? null,
                'defecate' => $request->defecate ?? null,
                'suck_reflex' => $request->suck_reflex ?? null,
                'yellow_24' => $request->yellow_24 ?? null,
                'vit_k_injection' => $request->vit_k_injection ?? null,
                'hepatitis_imunization' => $request->hepatitis_imunization ?? null,
                'assesment' => $request->assesment ?? null,
                'service_planning' => $request->service_planning ?? null,
                'counseling' => $request->counseling ?? null,
                'action' => $request->action ?? null,
            ]);
        } else {
            // create new born baby medical checkup
            $newbornBaby = NewBorn::create([
                'medical_checkup_id' => $this->medicalCheckup->id,
                'baby_name' => $request->baby_name ?? null,
                'baby_birth_date' => $request->baby_birth_date ?? null,
                'baby_birth_time' => $request->baby_birth_time ?? null,
                'childbirth_complications' => $request->childbirth_complications ?? null,
                'father_name' => $request->father_name ?? null,
                'address' => $request->address ?? null,
                'subjective' => $request->subjective ?? null,
                'date_of_service' => now()->format('Y-m-d'),
                'imd_status' => $request->imd_status ?? false,
                'weight' => $request->weight ?? null,
                'height' => $request->height ?? null,
                'head_circumference' => $request->head_circumference ?? null,
                'heart_rate' => $request->heart_rate ?? null,
                'head_caput' => $request->head_caput ?? null,
                'cephal_hematoma' => $request->cephal_hematoma ?? false,
                'fraktur' => $request->fraktur ?? false,
                'sianosis' => $request->sianosis ?? false,
                'genetalia' => $request->genetalia ?? false,
                'urination' => $request->urination ?? false,
                'defecate' => $request->defecate ?? false,
                'suck_reflex' => $request->suck_reflex ?? false,
                'yellow_24' => $request->yellow_24 ?? false,
                'vit_k_injection' => $request->vit_k_injection ?? false,
                'hepatitis_imunization' => $request->hepatitis_imunization ?? false,
                'assesment' => $request->assesment ?? null,
                'service_planning' => $request->service_planning ?? null,
                'counseling' => $request->counseling ?? null,
                'action' => $request->action ?? null,
            ]);
        }

        $this->storePrescriptions($request->prescriptions);
        $this->storeAdditionalCheckup($request);
    }

    protected function storePregnancy(Request $request)
    {
        $request->validate([
            'mother_name'                   => 'nullable',
            'mother_birth_date'             => 'nullable',
            'mother_age'                    => 'nullable',
            'mother_blood_type'             => 'nullable',
            'father_name'                   => 'nullable',
            'family_registration_number'    => 'nullable',
            'address'                       => 'nullable',
            'gravida'                       => 'nullable|max:8',
            'paritas'                       => 'nullable|max:8',
            'abortus'                       => 'nullable|max:8',
            'pregnancy_spacing'             => 'nullable|max:8',
            'number_of_visits'              => 'nullable|max:8',
            'hpht'                          => 'nullable',
            'htp'                           => 'nullable',
            'gestational_age'               => 'nullable|max:8',
            'number_of_trimester'           => 'nullable|max:8',
            'weight_before_pregnancy'       => 'nullable|max:8',
            'weight'                        => 'nullable|max:8',
            'height'                        => 'nullable|max:8',
            'systolic'                      => 'nullable|max:8',
            'systolic_blood_pressure'       => 'nullable|max:8',
            'diastolic'                     => 'nullable|max:8',
            'fundal_height'                 => 'nullable|max:8',
            'arm_circumference'             => 'nullable|max:8',
            'nutritional_status'            => 'nullable',
            'patellar_reflex'               => 'nullable|max:8',
            'swollen_foot'                  => 'nullable|max:8',
            'estimated_fetal_weight'        => 'nullable|max:8',
            'fetal_heart_rate'              => 'nullable|max:8',
            'location_of_the_fetus'         => 'nullable',
            'presentation'                  => 'nullable|max:8',
            'number_of_fetuses'             => 'nullable|max:8',
            'td_immunization'               => 'nullable',
            'td_immunization_status'        => 'nullable',
            'hemoglobin_lab'                => 'nullable|max:8',
            'urine_reduction_lab'           => 'nullable|max:8',
            'blood_sugar_reduction_lab'     => 'nullable|max:8',
            'hiv'                           => 'nullable|max:8',
            'sipilis'                       => 'nullable|max:8',
            'hbsag'                         => 'nullable|max:8',
            'subjective'                    => 'nullable',
            'assesment'                     => 'nullable',
            'service_planning'              => 'nullable',
            'counseling'                    => 'nullable',
            'complication'                  => 'nullable',
            'action'                        => 'nullable',
        ]);

        PregnancyTest::updateOrCreate(
            [
                'medical_checkup_id' => $this->medicalCheckup->id,
            ],
            [
                'medical_checkup_id' => $this->medicalCheckup->id,
                'mother_name' => $request->mother_name ?? null,
                'mother_birth_date' => $request->mother_birth_date ?? null,
                'mother_age' => $request->mother_age ?? null,
                'mother_blood_type' => $request->mother_blood_type ?? null,
                'father_name' => $request->father_name ?? null,
                'family_registration_number' => $request->family_registration_number ?? null,
                'address' => $request->address ?? null,
                'gravida' => $request->gravida ?? null,
                'paritas' => $request->paritas ?? null,
                'abortus' => $request->abortus ?? null,
                'pregnancy_spacing' => $request->pregnancy_spacing ?? null,
                'number_of_visits' => $request->number_of_visits ?? null,
                'hpht' => $request->hpht ?? null,
                'htp' => $request->htp ?? null,
                'gestational_age' => $request->gestational_age ?? null,
                'number_of_trimester' => $request->number_of_trimester ?? null,
                'weight_before_pregnancy' => $request->weight_before_pregnancy ?? null,
                'weight' => $request->weight ?? null,
                'height' => $request->height ?? null,
                'systolic' => $request->systolic ?? null,
                'systolic_blood_pressure' => $request->systolic_blood_pressure ?? null,
                'diastolic' => $request->diastolic ?? null,
                'fundal_height' => $request->fundal_height ?? null,
                'arm_circumference' => $request->arm_circumference ?? null,
                'nutritional_status' => $request->nutritional_status ?? null,
                'patellar_reflex' => $request->patellar_reflex ?? null,
                'swollen_foot' => $request->swollen_foot ?? null,
                'estimated_fetal_weight' => $request->estimated_fetal_weight ?? null,
                'fetal_heart_rate' => $request->fetal_heart_rate ?? null,
                'location_of_the_fetus' => $request->location_of_the_fetus ?? null,
                'presentation' => $request->presentation ?? null,
                'number_of_fetuses' => $request->number_of_fetuses ?? null,
                'td_immunization' => $request->td_immunization ?? null,
                'td_immunization_status' => $request->td_immunization_status ?? null,
                'hemoglobin_lab' => $request->hemoglobin_lab ?? null,
                'urine_reduction_lab' => $request->urine_reduction_lab ?? null,
                'blood_sugar_reduction_lab' => $request->blood_sugar_reduction_lab ?? null,
                'hiv' => $request->hiv ?? null,
                'sipilis' => $request->sipilis ?? null,
                'hbsag' => $request->hbsag ?? null,
                'subjective' => $request->subjective ?? null,
                'assesment' => $request->assesment ?? null,
                'service_planning' => $request->service_planning ?? null,
                'counseling' => $request->counseling ?? null,
                'complication' => $request->complication ?? null,
                'action' => $request->action ?? null,
            ]
        );

        $this->storePrescriptions($request->prescriptions);
        $this->storeAdditionalCheckup($request);
    }

    protected function storeChildbirth(Request $request)
    {
        $request->validate([
            'mother_name'                           => 'nullable',
            'mother_birth_date'                     => 'nullable',
            'mother_age'                            => 'nullable',
            'mother_blood_type'                     => 'nullable',
            'father_name'                           => 'nullable',
            'family_registration_number'            => 'nullable',
            'address'                               => 'nullable',
            'gravida'                               => 'nullable',
            'paritas'                               => 'nullable',
            'abortus'                               => 'nullable',
            'pregnancy_spacing'                     => 'nullable',
            'hpht'                                  => 'nullable',
            'htp'                                   => 'nullable',
            'gestational_age'                       => 'nullable',
            'weight_before_pregnancy'               => 'nullable',
            'weight'                                => 'nullable',
            'height'                                => 'nullable',
            'systolic'                              => 'nullable',
            'diastolic'                             => 'nullable',
            'fundal_height'                         => 'nullable',
            'arm_circumference'                     => 'nullable',
            'nutritional_status'                    => 'nullable',
            'patellar_reflex'                       => 'nullable',
            'swollen_foot'                          => 'nullable',
            'estimated_fetal_weight'                => 'nullable',
            'fetal_heart_rate'                      => 'nullable',
            'location_of_the_fetus'                 => 'nullable',
            'presentation'                          => 'nullable',
            'number_of_fetuses'                     => 'nullable',
            'td_immunization'                       => 'nullable',
            'hemoglobin_lab'                        => 'nullable',
            'urine_reduction_lab'                   => 'nullable',
            'blood_sugar_reduction_lab'             => 'nullable',
            'hiv'                                   => 'nullable',
            'sipilis'                               => 'nullable',
            'hbsag'                                 => 'nullable',
        ]);

        $childbirth = Childbirth::query()
            ->with([
                'firstChildbirth',
                'secondChildbirth',
                'thirdChildbirth',
                'fourthChildbirth',
                'fifthChildbirth',
                'childbeds'
            ])
            ->where('medical_checkup_id', $this->medicalCheckup->id)
            ->first();


        if (isset($childbirth)) {
            $fatogram = $childbirth->fatogram;
            if ($request->file('fatogram')) {
                $request->validate([
                    'fatogram' => 'file|max:10240'
                ]);

                $fatogram = $request->file('fatogram')->store('public/fatogram');
            }

            $childbirth->update([
                'medical_checkup_id' => $this->medicalCheckup->id,
                'mother_name' => $request->mother_name ?? null,
                'mother_birth_date' => $request->mother_birth_date ?? null,
                'mother_age' => $request->mother_age ?? null,
                'mother_blood_type' => $request->mother_blood_type ?? null,
                'father_name' => $request->father_name ?? null,
                'family_registration_number' => $request->family_registration_number ?? null,
                'address' => $request->address ?? null,
                'gravida' => $request->gravida ?? null,
                'paritas' => $request->paritas ?? null,
                'abortus' => $request->abortus ?? null,
                'pregnancy_spacing' => $request->pregnancy_spacing ?? null,
                'hpht' => $request->hpht ?? null,
                'htp' => $request->htp ?? null,
                'gestational_age' => $request->gestational_age ?? null,
                'weight_before_pregnancy' => $request->weight_before_pregnancy ?? null,
                'weight' => $request->weight ?? null,
                'height' => $request->height ?? null,
                'systolic' => $request->systolic ?? null,
                'diastolic' => $request->diastolic ?? null,
                'fundal_height' => $request->fundal_height ?? null,
                'arm_circumference' => $request->arm_circumference ?? null,
                'nutritional_status' => $request->nutritional_status ?? null,
                'patellar_reflex' => $request->patellar_reflex ?? null,
                'swollen_foot' => $request->swollen_foot ?? null,
                'estimated_fetal_weight' => $request->estimated_fetal_weight ?? null,
                'fetal_heart_rate' => $request->fetal_heart_rate ?? null,
                'location_of_the_fetus' => $request->location_of_the_fetus ?? null,
                'presentation' => $request->presentation ?? null,
                'number_of_fetuses' => $request->number_of_fetuses ?? null,
                'td_immunization' => $request->td_immunization ?? null,
                'hemoglobin_lab' => $request->hemoglobin_lab ?? null,
                'urine_reduction_lab' => $request->urine_reduction_lab ?? null,
                'blood_sugar_reduction_lab' => $request->blood_sugar_reduction_lab ?? null,
                'hiv' => $request->hiv ?? null,
                'sipilis' => $request->sipilis ?? null,
                'hbsag' => $request->hbsag ?? null,
                'fatogram' => $fatogram,
                'assesment' => $request->assesment ?? null,
                'stage_fifth_Management' => $request->stage_fifth_Management ?? null,
                'breast_milk_expenditures' => $request->breast_milk_expenditures ?? null,
                'breast_care' => $request->breast_care ?? null,
                'postpartum_danger_signs_counseling' => $request->postpartum_danger_signs_counseling ?? null,
            ]);
        } else {
            $fatogram = '';
            if ($request->file('fatogram')) {
                $fatogram = $request->file('fatogram')->store('public/fatogram');
            }

            $childbirth = Childbirth::create([
                'medical_checkup_id' => $this->medicalCheckup->id,
                'mother_name' => $request->mother_name ?? null,
                'mother_birth_date' => $request->mother_birth_date ?? null,
                'mother_age' => $request->mother_age ?? null,
                'mother_blood_type' => $request->mother_blood_type ?? null,
                'father_name' => $request->father_name ?? null,
                'family_registration_number' => $request->family_registration_number ?? null,
                'address' => $request->address ?? null,
                'gravida' => $request->gravida ?? null,
                'paritas' => $request->paritas ?? null,
                'abortus' => $request->abortus ?? null,
                'pregnancy_spacing' => $request->pregnancy_spacing ?? null,
                'hpht' => $request->hpht ?? null,
                'htp' => $request->htp ?? null,
                'gestational_age' => $request->gestational_age ?? null,
                'weight_before_pregnancy' => $request->weight_before_pregnancy ?? null,
                'weight' => $request->weight ?? null,
                'height' => $request->height ?? null,
                'systolic' => $request->systolic ?? null,
                'diastolic' => $request->diastolic ?? null,
                'fundal_height' => $request->fundal_height ?? null,
                'arm_circumference' => $request->arm_circumference ?? null,
                'nutritional_status' => $request->nutritional_status ?? null,
                'patellar_reflex' => $request->patellar_reflex ?? null,
                'swollen_foot' => $request->swollen_foot ?? null,
                'estimated_fetal_weight' => $request->estimated_fetal_weight ?? null,
                'fetal_heart_rate' => $request->fetal_heart_rate ?? null,
                'location_of_the_fetus' => $request->location_of_the_fetus ?? null,
                'presentation' => $request->presentation ?? null,
                'number_of_fetuses' => $request->number_of_fetuses ?? null,
                'td_immunization' => $request->td_immunization ?? null,
                'hemoglobin_lab' => $request->hemoglobin_lab ?? null,
                'urine_reduction_lab' => $request->urine_reduction_lab ?? null,
                'blood_sugar_reduction_lab' => $request->blood_sugar_reduction_lab ?? null,
                'hiv' => $request->hiv ?? null,
                'sipilis' => $request->sipilis ?? null,
                'hbsag' => $request->hbsag ?? null,
                'fatogram' => $fatogram,
                'assesment' => $request->assesment ?? null,
                'stage_fifth_Management' => $request->stage_fifth_Management ?? null,
                'breast_milk_expenditures' => $request->breast_milk_expenditures ?? null,
                'breast_care' => $request->breast_care ?? null,
                'postpartum_danger_signs_counseling' => $request->postpartum_danger_signs_counseling ?? null,
            ]);
        }

        if(count($request->first_childbirth) > 0) $this->storeFirstChildbirth($childbirth, $request->first_childbirth);
        if(count($request->second_childbirth) > 0) $this->storeSecondChildbirth($childbirth, $request->second_childbirth);
        if(count($request->third_childbirth) > 0) $this->storeThirdChildbirth($childbirth, $request->third_childbirth);
        if(count($request->fourth_childbirth) > 0) $this->storeFourthChildbirth($childbirth, $request->fourth_childbirth);
        // if(count($request->fifth_childbirth) > 0) $this->storeFifthChildbirth($childbirth, $request->fifth_childbirth);
        if(count($request->childbeds) > 0) $this->storeChildbeds($childbirth, $request->childbeds);
    }

    protected function storeFamilyPlan(Request $request)
    {
        $request->validate([
            'mother_name'                   => 'nullable',
            'mother_birth_date'             => 'nullable',
            'mother_age'                    => 'nullable',
            'mother_blood_type'             => 'nullable',
            'father_name'                   => 'nullable',
            'family_registration_number'    => 'nullable',
            'address'                       => 'nullable',
            'subjective'                    => 'nullable',
            'date_of_service'               => 'nullable',
            'weight'                        => 'nullable',
            'height'                        => 'nullable',
            'systolic'                      => 'nullable',
            'diastolic'                     => 'nullable',
            'current_birth_control'         => 'nullable',
            'assesment'                     => 'nullable',
            'service_planning'              => 'nullable',
            'counseling'                    => 'nullable',
            'action'                        => 'nullable',
        ]);

        FamilyPlanning::updateOrCreate(
            [
                'medical_checkup_id' => $this->medicalCheckup->id,
            ],
            [
                'mother_name' => $request->mother_name ?? null,
                'mother_birth_date' => $request->mother_birth_date ?? null,
                'mother_age' => $request->mother_age ?? null,
                'mother_blood_type' => $request->mother_blood_type ?? null,
                'father_name' => $request->father_name ?? null,
                'family_registration_number' => $request->family_registration_number ?? null,
                'address' => $request->address ?? null,
                'subjective' => $request->subjective ?? null,
                'date_of_service' => $request->appointment->date ?? null,
                'weight' => $request->weight ?? null,
                'height' => $request->height ?? null,
                'systolic' => $request->systolic ?? null,
                'diastolic' => $request->diastolic ?? null,
                'current_birth_control' => $request->current_birth_control ?? null,
                'assesment' => $request->assesment ?? null,
                'service_planning' => $request->service_planning ?? null,
                'counseling' => $request->counseling ?? null,
                'action' => $request->action ?? null,
            ]
        );

        $this->storePrescriptions($request->prescriptions);
        $this->storeAdditionalCheckup($request);
    }

    protected function storeImmunization(Request $request)
    {
        $request->validate([
            'baby_name'                     => 'nullable',
            'baby_birth_date'               => 'nullable',
            'baby_age'                      => 'nullable',
            'baby_blood_type'               => 'nullable',
            'mother_name'                   => 'nullable',
            'family_registration_number'    => 'nullable',
            'address'                       => 'nullable',
            'subjective'                    => 'nullable',
            'patient_type'                  => 'nullable',
            'weight'                        => 'nullable',
            'height'                        => 'nullable',
            'imunization_type'              => 'nullable',
            'assesment'                     => 'nullable',
            'service_planning'              => 'nullable',
            'counseling'                    => 'nullable',
            'action'                        => 'nullable',
        ]);

        Immunization::updateOrCreate(
            [
                'medical_checkup_id' => $this->medicalCheckup->id,
            ],
            [
                'medical_checkup_id' => $this->medicalCheckup->id,
                'baby_name' => $request->baby_name ?? null,
                'baby_birth_date' => $request->baby_birth_date ?? null,
                'baby_age' => $request->baby_age ?? null,
                'baby_blood_type' => $request->baby_blood_type ?? null,
                'mother_name' => $request->mother_name ?? null,
                'family_registration_number' => $request->family_registration_number ?? null,
                'address' => $request->address ?? null,
                'date_of_service' => now()->format('Y-m-d'),
                'subjective' => $request->subjective ?? null,
                'patient_type' => $request->patient_type ?? null,
                'weight' => $request->weight ?? null,
                'height' => $request->height ?? null,
                'imunization_type' => $request->imunization_type ?? null,
                'assesment' => $request->assesment ?? null,
                'service_planning' => $request->service_planning ?? null,
                'counseling' => $request->counseling ?? null,
                'action' => $request->action ?? null,
            ]
        );

        $this->storePrescriptions($request->prescriptions);
        $this->storeAdditionalCheckup($request);
    }

    protected function updateAppointmentStatus()
    {
        $this->appointment->update([
            'booking_status' => BookingStatus::COMPLETED
        ]);
    }

    protected function storeFirstChildbirth(Childbirth $childbirth, $request)
    {
        FirstChildbirth::updateOrCreate(
            [
                'childbirth_id' => $childbirth->id,
            ],
            [
                'childbirth_id' => $childbirth->id,
                'checkup_date' => $request['checkup_date'] ?? null,
                'subjective' => $request['subjective'] ?? null,
                'systolic' => $request['systolic'] ?? null,
                'diastolic' => $request['diastolic'] ?? null,
                'pulse' => $request['pulse'] ?? null,
                'respiratory_rate' => $request['respiratory_rate'] ?? null,
                'temperature' => $request['temperature'] ?? null,
                'awareness' => $request['awareness'] ?? null,
                'height_of_fundus' => $request['height_of_fundus'] ?? null,
                'estimated_fetal_weight' => $request['estimated_fetal_weight'] ?? null,
                'fetal_heart_rate' => $request['fetal_heart_rate'] ?? null,
                'location_of_the_fetus' => $request['location_of_the_fetus'] ?? null,
                'presentation' => $request['presentation'] ?? null,
                'number_of_fetuses' => $request['number_of_fetuses'] ?? null,
                'start_his' => $request['start_his'] ?? null,
                'current_his' => $request['current_his'] ?? null,
                'internal_examination' => $request['internal_examination'] ?? null,
                'external_genitalia' => $request['external_genitalia'] ?? null,
                'portio' => $request['portio'] ?? null,
                'fetal_opening' => $request['fetal_opening'] ?? null,
                'amniotic_fluid' => $request['amniotic_fluid'] ?? null,
                'assesment' => $request['assesment'] ?? null,
                'stage_management' => $request['stage_management'] ?? null,
            ]
        );

        $this->storePrescriptions($request['prescriptions'] ?? [], 1);
    }

    protected function storeSecondChildbirth(Childbirth $childbirth, $request)
    {
        SecondChildbirth::updateOrCreate(
            [
                'childbirth_id' => $childbirth->id,
            ],
            [
                'childbirth_id' => $childbirth->id,
                'checkup_date' => $request['checkup_date'] ?? null,
                'subjective' => $request['subjective'] ?? null,
                'systolic' => $request['systolic'] ?? null,
                'diastolic' => $request['diastolic'] ?? null,
                'pulse' => $request['pulse'] ?? null,
                'respiratory_rate' => $request['respiratory_rate'] ?? null,
                'temperature' => $request['temperature'] ?? null,
                'awareness' => $request['awareness'] ?? null,
                'current_his' => $request['current_his'] ?? null,
                'internal_examination' => $request['internal_examination'] ?? null,
                'external_genitalia' => $request['external_genitalia'] ?? null,
                'portio' => $request['portio'] ?? null,
                'fetal_opening' => $request['fetal_opening'] ?? null,
                'amniotic_fluid' => $request['amniotic_fluid'] ?? null,
                'presentation' => $request['presentation'] ?? null,
                'long_time' => $request['long_time'] ?? null,
                'baby_birth_date' => $request['baby_birth_date'] ?? null,
                'imd_status' => $request['imd_status'] ?? null,
                'imd_success_time' => $request['imd_success_time'] ?? null,
                'assesment' => $request['assesment'] ?? null,
                'stage_management' => $request['stage_management'] ?? null,
            ]
        );

        $this->storePrescriptions($request['prescriptions'] ?? [], 2);
    }

    protected function storeThirdChildbirth(Childbirth $childbirth, $request)
    {
        ThirdChildbirth::updateOrCreate(
            [
                'childbirth_id' => $childbirth->id,
            ],
            [
                'childbirth_id' => $childbirth->id,
                'checkup_date' => $request['checkup_date'] ?? null,
                'awareness' => $request['awareness'] ?? null,
                'subjective' => $request['subjective'] ?? null,
                'administration_of_oxytocin' => $request['administration_of_oxytocin'] ?? null,
                'removal_of_the_placenta' => $request['removal_of_the_placenta'] ?? null,
                'expulsion_of_the_placenta' => $request['expulsion_of_the_placenta'] ?? null,
                'time_of_placenta_birth' => $request['time_of_placenta_birth'] ?? null,
                'placenta_manual' => $request['placenta_manual'] ?? null,
                'intact_cotyledons' => $request['intact_cotyledons'] ?? null,
                'intact_membranes' => $request['intact_membranes'] ?? null,
                'bleeding' => $request['bleeding'] ?? null,
                'uterine_contractions' => $request['uterine_contractions'] ?? null,
                'long_time' => $request['long_time'] ?? null,
                'stage_management' => $request['stage_management'] ?? null,
                'assesment' => $request['assesment'] ?? null,
            ]
        );

        $this->storePrescriptions($request['prescriptions'] ?? [], 3);
    }

    protected function storeFourthChildbirth(Childbirth $childbirth, $request)
    {
        FourthChildbirth::updateOrCreate(
            [
                'childbirth_id' => $childbirth->id,
            ],
            [
                'childbirth_id' => $childbirth->id,
                'checkup_date' => $request['checkup_date'] ?? null,
                'subjective' => $request['subjective'] ?? null,
                'systolic' => $request['systolic'] ?? null,
                'diastolic' => $request['diastolic'] ?? null,
                'pulse' => $request['pulse'] ?? null,
                'respiratory_rate' => $request['respiratory_rate'] ?? null,
                'temperature' => $request['temperature'] ?? null,
                'awareness' => $request['awareness'] ?? null,
                'height_of_fundus' => $request['height_of_fundus'] ?? null,
                'uterine_contractions' => $request['uterine_contractions'] ?? null,
                'empty_bladder' => $request['empty_bladder'] ?? null,
                'perineal_wounds' => $request['perineal_wounds'] ?? null,
                'degree_of_perineal_wound' => $request['degree_of_perineal_wound'] ?? null,
                'tailoring' => $request['tailoring'] ?? null,
                'assesment' => $request['assesment'] ?? null,
                'stage_management' => $request['stage_management'] ?? null,
            ]
        );

        $this->storePrescriptions($request['prescriptions'] ?? [], 4);
    }

    protected function storeFifthChildbirth(Childbirth $childbirth, $request)
    {
        $fifthChildbirth = FifthChildbirth::query()
            ->where('childbirth_id', $childbirth->id)
            ->first();

        if (isset($fifthChildbirth)) {
            $fifthChildbirth->update([
                'stage_management' => $request->fifth_stage_management ?? null,
                'assesment' => $request->fifth_assesment ?? null,
            ]);
        } else {
            $fifthChildbirth = FifthChildbirth::create([
                'childbirth_id' => $childbirth->id,
                'stage_management' => $request->fifth_stage_management ?? null,
                'assesment' => $request->fifth_assesment ?? null,
            ]);
        }

        $this->storePrescriptions($request->prescriptions ?? [], 5);
    }

    protected function storeChildbeds(Childbirth $childbirth, $request)
    {
        $titles = [
            '15 Menit Ke-1',
            '15 Menit Ke-2',
            '15 Menit Ke-3',
            '15 Menit Ke-4',
            '30 Menit Ke-5',
            '30 Menit Ke-6',
        ];

        if (is_array($request) && count($request) > 0) {
            foreach ($request as $key => $childbed) {
                if (isset($childbed['id'])) {
                    Childbed::query()
                        ->where('id', $childbed['id'])
                        ->where('key', $key)
                        ->update([
                            'key' => $key,
                            'title' => $titles[$key],
                            'childbirth_id' => $childbirth->id,
                            'checkup_date' => $childbed['checkup_date'] ?? null,
                            'consciousness' => $childbed['consciousness'] ?? null,
                            'subjective' => $childbed['subjective'] ?? null,
                            'systolic' => $childbed['systolic'] ?? null,
                            'diastolic' => $childbed['diastolic'] ?? null,
                            'pulse' => $childbed['pulse'] ?? null,
                            'respiratory_rate' => $childbed['respiratory_rate'] ?? null,
                            'temperature' => $childbed['temperature'] ?? null,
                            'awareness' => $childbed['awareness'] ?? null,
                            'height_of_uterine_fundus' => $childbed['height_of_uterine_fundus'] ?? null,
                            'uterine_contractions' => $childbed['uterine_contractions'] ?? null,
                            'empty_bladder' => $childbed['empty_bladder'] ?? null,
                            'bleeding' => $childbed['bleeding'] ?? null,
                        ]);
                } else {
                    Childbed::create([
                        'key' => $key,
                        'title' => $titles[$key],
                        'childbirth_id' => $childbirth->id,
                        'checkup_date' => $childbed['checkup_date'] ?? null,
                        'consciousness' => $childbed['consciousness'] ?? null,
                        'subjective' => $childbed['subjective'] ?? null,
                        'systolic' => $childbed['systolic'] ?? null,
                        'diastolic' => $childbed['diastolic'] ?? null,
                        'pulse' => $childbed['pulse'] ?? null,
                        'respiratory_rate' => $childbed['respiratory_rate'] ?? null,
                        'temperature' => $childbed['temperature'] ?? null,
                        'awareness' => $childbed['awareness'] ?? null,
                        'height_of_uterine_fundus' => $childbed['height_of_uterine_fundus'] ?? null,
                        'uterine_contractions' => $childbed['uterine_contractions'] ?? null,
                        'empty_bladder' => $childbed['empty_bladder'] ?? null,
                        'bleeding' => $childbed['bleeding'] ?? null,
                    ]);
                }
            }
        }
    }
}
