<?php

namespace App\Controllers\HR;

use App\Controllers\BaseController;
use App\Models\DepartemenModel;
use App\Models\HR\PersonalDataModel;
use App\Models\HR\EmergencyContactModel;
use App\Models\HR\EmployeeModel;
use App\Models\HR\EmployeeEducationModel;
use App\Models\HR\EmployeeTrainingModel;
use App\Models\HR\EmployeeLanguageModel;

use App\Models\HR\SkillModel;
use App\Models\HR\FamilyChildrenModel;
use App\Models\HR\FamilyCoreModel;
use App\Models\HR\FamilyParentsModel;
use App\Models\HR\FamilySiblingModel;
use App\Models\Login\UserModel;
use App\Models\Users\JabatanModel;

use DateTime;

class BiodataController extends BaseController
{
    public function personalData()
    {
        $personalDataModel = new PersonalDataModel();
        $userModel = new UserModel();

        $data = [
            'personal' => $personalDataModel
                ->where('initial', session()->get('inisial'))
                ->first(),
            'user' => $userModel
                ->where('inisial', session()->get('inisial'))
                ->first(),
        ];

        if (!empty($data['personal'])) {
            return redirect()->to('/biodata/employee-data');
        }

        return view('/hr/personal-data', $data);
    }

    public function personalDataInput($initial)
    {
        $personalDataModel = new PersonalDataModel();
        $emergencyContactModel = new EmergencyContactModel();

        $birthPlace = $this->request->getPost('birthPlace');
        $rawBirthDate = $this->request->getPost('birthDate'); // Y-m-d

        $dateObj = \DateTime::createFromFormat('Y-m-d', $rawBirthDate);
        $birthDate = $dateObj->format('d/m/Y');



        $personalData = [
            'nik'               => session()->get('nik'),
            'initial'           => $initial,

            // Data Pribadi
            'id_number'         => $this->request->getPost('idNumber'),
            'full_name'         => $this->request->getPost('fullName'),
            'nickname'          => $this->request->getPost('nickname'),
            'birth_place_date'  => $birthPlace . ', ' . $birthDate,
            'gender'            => $this->request->getPost('gender'),
            'blood_type'        => $this->request->getPost('bloodType'),
            'nationality'       => $this->request->getPost('nationality'),
            'religion'          => $this->request->getPost('religion'),
            'family_status'     => $this->request->getPost('familyStatus'),

            // Alamat Tinggal Saat Ini
            'address_current'   => $this->request->getPost('addressCurrent'),
            'rt_current'        => $this->request->getPost('rtCurrent'),
            'rw_current'        => $this->request->getPost('rwCurrent'),
            'suburb_current'    => $this->request->getPost('suburbCurrent'),
            'district_current'  => $this->request->getPost('districtCurrent'),
            'city_current'      => $this->request->getPost('cityCurrent'),
            'postal_code_current' => $this->request->getPost('postalCodeCurrent'),
            'province_current'  => $this->request->getPost('provinceCurrent'),
            'ownership_current' => $this->request->getPost('ownershipCurrent'),

            // Alamat Sesuai KTP
            'address_ktp'       => $this->request->getPost('addressKtp'),
            'rt_ktp'            => $this->request->getPost('rtKtp'),
            'rw_ktp'            => $this->request->getPost('rwKtp'),
            'suburb_ktp'        => $this->request->getPost('suburbKtp'),
            'district_ktp'      => $this->request->getPost('districtKtp'),
            'city_ktp'          => $this->request->getPost('cityKtp'),
            'postal_code_ktp'   => $this->request->getPost('postalCodeKtp'),
            'province_ktp'      => $this->request->getPost('provinceKtp'),
            'ownership_ktp'     => $this->request->getPost('ownershipKtp'),

            // Kontak
            'home_phone'        => $this->request->getPost('homePhone'),
            'mobile_phone'      => $this->request->getPost('mobilePhone'),
            'email'             => $this->request->getPost('email'),
        ];

        $emergencyContact = [
            'initial'           => $initial,

            'emergency_name'    => $this->request->getPost('emergencyName'),
            'emergency_relationship' => $this->request->getPost('emergencyRelationship'),
            'emergency_address' => $this->request->getPost('emergencyAddress'),
            'emergency_rt'      => $this->request->getPost('emergencyRt'),
            'emergency_rw'      => $this->request->getPost('emergencyRw'),
            'emergency_suburb'  => $this->request->getPost('emergencySuburb'),
            'emergency_district' => $this->request->getPost('emergencyDistrict'),
            'emergency_city'    => $this->request->getPost('emergencyCity'),
            'emergency_province' => $this->request->getPost('emergencyProvince'),
            'emergency_postal_code' => $this->request->getPost('emergencyPostalCode'),
            'emergency_home_phone'  => $this->request->getPost('emergencyHomePhone'),
            'emergency_mobile_phone' => $this->request->getPost('emergencyMobilePhone'),
        ];

        $photo = $this->request->getFile('foto');
        if ($photo && $photo->isValid()) {
            $photoRandName  = $photo->getRandomName();
            $photoPath      = ROOTPATH . 'public/biodata-photos/';
            $photo->move($photoPath, $photoRandName);
            $personalData['photo'] = $photoRandName;
        }




        try {
            $personalDataModel->insert($personalData);
            $emergencyContactModel->insert($emergencyContact);

            return view('/biodata/personal-data');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('message', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function employeeData()
    {
        $employeeModel = new EmployeeModel();
        $userModel = new UserModel();
        $deptModel = new DepartemenModel();
        $positionModel = new JabatanModel();

        $data = [
            'employee' => $employeeModel
                ->where('initial', session()->get('inisial'))
                ->first(),
            'user' => $userModel
                ->where('inisial', session()->get('inisial'))
                ->first(),
            'departements'  => $deptModel->findAll(),
            'positions'     => $positionModel->findAll()
        ];

        if (!empty($data['employee'])) {
            return redirect()->to('/biodata/family-data');
        }
        return view('/hr/personal-data-page-2', $data);
    }

    public function employeeDataInput($initial)
    {
        $employeeModel = new EmployeeModel();
        $employeeEducationModel = new EmployeeEducationModel();
        $employeeLanguageModel = new EmployeeLanguageModel();
        $employeeTrainingModel = new EmployeeTrainingModel();

        $employeeData = [
            'nik'                   => session()->get('nik'),
            'initial'               => $initial,
            'start_date'            => $this->request->getPost('startDate'),
            'employee_number'       => $this->request->getPost('employeeNumber'),
            'current_position'      => $this->request->getPost('currentPosition'),
            'division'              => $this->request->getPost('division'),
            'employee_group'        => $this->request->getPost('employeeGroup'),
            'employee_status'       => $this->request->getPost('employeeStatus'),

            'bpjs_kt'               => $this->request->getPost('bpjsKt'),
            'bpjs_kt_number'        => $this->request->getPost('bpjsKtNumber'),
            'bpjs_ks'               => $this->request->getPost('bpjsKs'),
            'bpjs_ks_number'        => $this->request->getPost('bpjsKsNumber'),
            'insurance'             => $this->request->getPost('insurance'),
            'insurance_number'      => $this->request->getPost('insuranceNumber'),

            'bank_name'             => $this->request->getPost('bankName'),
            'account_number'        => $this->request->getPost('accountNumber'),
            'account_holder_name'   => $this->request->getPost('accountHolderName'),

            'bpr_natasha'             => $this->request->getPost('bprnatasha'),
            'bpr_natasha_number'        => $this->request->getPost('bprnatashanumber'),
            'bpr_natasha_name'   => $this->request->getPost('bpr_natasha_name'),

            'npwp'                  => $this->request->getPost('npwp'),
            'npwp_number'           => $this->request->getPost('npwpNumber'),
            'npwp_address'           => $this->request->getPost('npwpAddress'),
        ];

        $employeeModel->insert($employeeData);
        $employeeId = $employeeModel->getInsertID();

        $data = $this->request->getPost(); // <-- BARIS INI WAJIB ADA
        // Array Jenjang Pendidikan
        $levels = ['sd', 'sltp', 'slta', 'd3', 's1', 'sekolah_profesi', 's2s3'];

        foreach ($levels as $prefix) {

            $instKey = $prefix . 'Institution';

            if (!empty($data[$instKey])) {

                $startMonth = $data[$prefix . 'StartMonth'] ?? null;
                $endMonth   = $data[$prefix . 'EndMonth'] ?? null;

                $eduData = [
                    'employee_id' => $employeeId,
                    'level'       => strtoupper($prefix === 's2s3' ? 'S2S3' : $prefix),

                    'institution' => $data[$instKey],
                    'city'        => $data[$prefix . 'City'] ?? null,
                    'major'       => $data[$prefix . 'Major'] ?? null,

                    // INI KUNCI UTAMANYA
                    'start_year'  => $startMonth ? $startMonth . '-01' : null,
                    'end_year'    => $endMonth   ? $endMonth   . '-01' : null,

                    'status'      => $data[$prefix . 'Status'] ?? 'Lulus',
                ];

                $employeeEducationModel->insert($eduData);
            }
        }


        if (isset($data['training']) && is_array($data['training'])) {
            foreach ($data['training'] as $training) {
                if (!empty($training['name'])) { // Hanya simpan jika nama pelatihan diisi
                    $trainData = [
                        'employee_id'       => $employeeId,
                        'name'              => $training['name'],
                        'city'              => $training['city'] ?? null,
                        'organizer'         => $training['organizer'] ?? null,
                        'date_month_year'   => $training['date'] ?? null,
                        'certified'         => $training['certified'] ?? 'Tidak',
                    ];
                    $employeeTrainingModel->insert($trainData);
                }
            }
        }

        if (isset($data['language']) && is_array($data['language'])) {
            foreach ($data['language'] as $language) {
                if (!empty($language['name'])) { // Hanya simpan jika nama bahasa diisi
                    $langData = [
                        'employee_id'       => $employeeId,
                        'language_name'     => $language['name'],
                        'listening_skill'   => $language['listening'] ?? null,
                        'reading_skill'     => $language['reading'] ?? null,
                        'speaking_skill'    => $language['speaking'] ?? null,
                        'writing_skill'     => $language['writing'] ?? null,
                    ];
                    $employeeLanguageModel->insert($langData);
                }
            }
        }

        try {
            return redirect()->to('/biodata/family-data');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('message', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function familyData()
    {
        $famCoreModel = new FamilyCoreModel();

        $data = [
            'user' => $famCoreModel
                ->where('initial', session()->get('inisial'))
                ->first(),
        ];

        if (!empty($data['user'])) {
            return redirect()->to('/biodata/personal-data-exist');
        }

        return view('/hr/personal-data-page-3');
    }

    public function familyDataInput($initial)
    {
        helper('text');
        $famChildrenModel = new FamilyChildrenModel();
        $famCoreModel = new FamilyCoreModel();
        $famParentsModel = new FamilyParentsModel();
        $famSiblingModel = new FamilySiblingModel();
        $skillModel = new SkillModel();

        //Skill
        $skills = $this->request->getPost('skills');
        if (!empty($skills)) {
            foreach ($skills as $skill) {
                $skillData = [
                    'initial'       => $initial,
                    'skill_type'    => $skill['type'],
                    'skill_level'   => $skill['level']
                ];
                $skillModel->insert($skillData);
            }
        }

        //Keluarga Inti
        $famCoreData = [
            'nik'           => session()->get('nik'),
            'initial'       => $initial,
            'spouse_name'   => $this->request->getPost('spouse_name'),
            'spouse_gender'   => $this->request->getPost('spouse_gender'),
            'spouse_birth_date'   => $this->request->getPost('spouse_birth_date'),
            'spouse_education'   => $this->request->getPost('spouse_education'),
            'spouse_job'   => $this->request->getPost('spouse_job'),
        ];
        $famCoreModel->insert($famCoreData);
        $famCoreId = $famCoreModel->getInsertID();

        // //Anak
        // $children = $this->request->getPost('children');
        // $famChildData = [];
        // if (!empty($children)) {
        //     foreach ($children as $child) {
        //         $childData = [
        //             'family_core_id'    => $famCoreId,
        //             'child_name'        => $child
        //         ];
        //         array_push($famChildData, $childData);
        //     }
        //     $famChildrenModel->insertBatch($famChildData);
        // }

        // ================== DATA ANAK ==================
        // $children = $this->request->getPost('children');
        $children = $this->request->getPost('children');

        $famChildData = [];

        if (!empty($children)) {
            foreach ($children as $child) {

                // Skip jika nama kosong
                if (empty($child['name'])) {
                    continue;
                }

                $famChildData[] = [
                    'family_core_id' => $famCoreId,
                    'child_name'     => title_case($child['name']),
                    'child_gender'         => $child['gender'] ?? null,
                    'child_birth_date'     => $child['birth_date'] ?? null,
                    'child_education'  => title_case($child['education'] ?? null),
                    'child_job'        => title_case($child['job'] ?? null),
                ];
            }

            if (!empty($famChildData)) {
                $famChildrenModel->insertBatch($famChildData);
            }
        }

        //Keluarga Ayah/Ibu
        // $famParentsData = [
        //     'initial'       => $initial,
        //     'father_name'   => $this->request->getPost('father_name'),
        //     'mother_name'   => $this->request->getPost('mother_name'),
        // ];
        // $famParentsModel->insert($famParentsData);
        // $famParentsId = $famParentsModel->getInsertID();

        // ================== ORANG TUA ==================
        $family = $this->request->getPost('family');

        $famParentsData = [
            'nik'                 => session()->get('nik'),
            'initial'             => $initial,

            // Ayah
            'father_name'         => $family['father']['name'] ?? null,
            'father_birth_date'   => $family['father']['birth_date'] ?? null,
            'father_education'    => $family['father']['education'] ?? null,
            'father_job'          => $family['father']['job'] ?? null,

            // Ibu
            'mother_name'         => $family['mother']['name'] ?? null,
            'mother_birth_date'   => $family['mother']['birth_date'] ?? null,
            'mother_education'    => $family['mother']['education'] ?? null,
            'mother_job'          => $family['mother']['job'] ?? null,
        ];

        $famParentsModel->insert($famParentsData);
        $famParentsId = $famParentsModel->getInsertID();

        // //Saudara
        // $siblings = $this->request->getPost('siblings');
        // $famSibData = [];
        // if (!empty($siblings)) {
        //     foreach ($siblings as $sib) {
        //         $sibData = [
        //             'family_parents_id'      => $famParentsId,
        //             'sibling_name'        => $sib
        //         ];
        //         array_push($famSibData, $sibData);
        //     }
        //     $famSiblingModel->insertBatch($famSibData);
        // }

        // ================== SAUDARA ==================
        $siblings = $this->request->getPost('family_children');

        $famSibData = [];

        if (!empty($siblings)) {
            foreach ($siblings as $sib) {

                // Skip baris kosong
                if (empty($sib['name'])) {
                    continue;
                }

                $famSibData[] = [
                    'family_parents_id'         => $famParentsId,
                    'sibling_name'              => title_case($sib['name']),
                    'sibling_gender'            => $sib['gender'] ?? null,
                    'sibling_birth_date'        => $sib['birth_date'] ?? null,
                    'sibling_education'         => title_case($sib['education']) ?? null,
                    'sibling_job'               => title_case($sib['job']) ?? null
                ];
            }

            if (!empty($famSibData)) {
                $famSiblingModel->insertBatch($famSibData);
            }
        }


        if (!empty($data['user'])) {
            return redirect()->to('/biodata/personal-data-exist');
        }

        return redirect()
            ->back()
            ->withInput()
            ->with('message', 'Data gagal tersimpan.');
    }

    public function personalDataExist()
    {
        $personalDataModel = new PersonalDataModel();
        $emergencyContactModel = new EmergencyContactModel();

        $employeeModel = new EmployeeModel();
        $employeeEducationModel = new EmployeeEducationModel();
        $employeeTrainingModel = new EmployeeTrainingModel();
        $employeeLanguageModel = new EmployeeLanguageModel();

        $famChildrenModel = new FamilyChildrenModel();
        $famCoreModel = new FamilyCoreModel();
        $famParentsModel = new FamilyParentsModel();
        $famSiblingModel = new FamilySiblingModel();
        $skillModel = new SkillModel();

        $employee = $employeeModel
            ->where('initial', session()->get('inisial'))
            ->first();
        $famCore = $famCoreModel
            ->where('initial', session()->get('inisial'))
            ->first();
        $famParents = $famParentsModel
            ->where('initial', session()->get('inisial'))
            ->first();

        $data = [
            'user'      => $personalDataModel
                ->where('initial', session()->get('inisial'))
                ->first(),
            'emergency' => $emergencyContactModel
                ->where('initial', session()->get('inisial'))
                ->first(),
            'employee'  => $employeeModel
                ->where('initial', session()->get('inisial'))
                ->first(),
            'employee_edu'      => $employeeEducationModel
                ->where('employee_id', $employee['id'])
                ->findAll(),
            'employee_train'    => $employeeTrainingModel
                ->where('employee_id', $employee['id'])
                ->findAll(),
            'employee_lang'     => $employeeLanguageModel
                ->where('employee_id', $employee['id'])
                ->findAll(),
            'fam_core'      => $famCore,
            'fam_children'  => $famChildrenModel
                ->where('family_core_id', $famCore['id'])
                ->findAll(),
            'fam_parents'   => $famParents,
            'fam_siblings'  => $famSiblingModel
                ->where('family_parents_id', $famParents['id'])
                ->findAll(),
            'skills'    => $skillModel
                ->where('initial', session()->get('inisial'))
                ->findAll()
        ];

        return view('/hr/personal-data-exist', $data);
    }
}
