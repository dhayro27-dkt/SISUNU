<?php    
	return [
        'name' => 'siepa',
        'backup' => [
            'disk' => 'backup_local'
        ],
        'menus' => [
            'registers' => [
                'competence-models.index',
                'competence-models.competences.index',
                'curricular-areas.index',
                'curricular-areas.courses.index',
                'payment-entities.index',
                'payment-entities.accounts.index',
                'payment-concepts.index',
                'headquarters.index',
                'headquarters.careers.index',
                'areas.index',
                'areas.courses.index',
                'areas.careers.index',
                'modalities.index',
                'modalities.requirements.index',
                'modalities.payment-types.index',
                'payment-types.index',
                'requirements.index',
                'questions.index',
                'questions.alternatives.index',
                'schools.index',
                'ubigeos.index',
                'native-languages.index',
                'foreign-languages.index',
                'disabilities.index',
                'nationalities.index',
                'countries.index',
                'places.index',
                'document-types.index',
                'evaluation-formulas.index',
                'authorities.index',
                'entrance-certificates.index',
            ],
            'processes' => [
                'processes.index',
                'processes.vacancies.index',
                'processes.statistics-vacancies.index',
            ],
            'convocatories' => [
                'convocatories.index',
                'convocatories.simulacrums.index',
                'convocatories.statistics-vacancies.index',
                'convocatory.settings.index'
            ],
            'postulants' => [
                'enrollments_postulants.index',
                'enrollments_postulants.edit',
                'enrollments_postulants.show'
            ],
            'participants' => [
                'enrollments_participants.index',
                'enrollments_participants.edit',
                'enrollments_participants.show'
            ],
            'cepreunu' => [
                'bulk-uploads.index',
                'cepreunu.applicants.index',
                'cepreunu.statistics.index'
            ],
            'evaluation_files' => [
                'evaluation.files.index'
            ],
            'evaluation_exams' => [
                'exams.index',
                'exams.manage.index'
            ],
            'evaluation_admissions' => [
                'evaluation.modality.index',
                'evaluation.modality.manage'
            ],
            'evaluation_simulacrums' => [
                'evaluation.simulacrum.index',
                'evaluation.simulacrum.manage'
            ],
            'results' => [
                'incoming_students.index',
                'processes.inmediately-bellow.index'
            ]
        ],
		'admin' => [
			'user' => [
				'dni' => '00000000',
				'fullname' => 'Administrador',
				'cellphone' => '-',
				'username' => 'admin',
				'email' => 'admin@unu.edu.pe',
				'password' => '123456789'
			],
		],
	];
