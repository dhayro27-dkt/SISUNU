<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::create(['name' => 'admin', 'description' => 'Administrador']);
        $permissions = config('json.permissions');

        foreach($permissions as $permission){
            Permission::create($permission)->assignRole($role);
        }

        // Permission::create(['name' => 'view_deposits', 'description' => 'Ver depósitos']);
        // Permission::create(['name' => 'create_deposits', 'description' => 'Crear depósitos']);
        // Permission::create(['name' => 'update_deposits', 'description' => 'Actualizar depósitos']);
        // Permission::create(['name' => 'search_deposits', 'description' => 'Buscar depósitos']);
        // Permission::create(['name' => 'delete_deposits', 'description' => 'Eliminar depósitos']);

        // Permission::create(['name' => 'view_collections', 'description' => 'Ver recaudos']);
        // Permission::create(['name' => 'create_collections', 'description' => 'Crear recaudos']);
        // Permission::create(['name' => 'show_detail_collections', 'description' => 'Ver Detalles de recaudos']);
        // Permission::create(['name' => 'search_collections', 'description' => 'Buscar recaudos']);
        // Permission::create(['name' => 'disabled_collections', 'description' => 'Inhabilitar recaudos']);
        // Permission::create(['name' => 'delete_collections', 'description' => 'Eliminar recaudos']);

        // Permission::create(['name' => 'view_postulants', 'description' => 'Ver postulantes']);
        // Permission::create(['name' => 'change_careers_postulants', 'description' => 'Cambiar carrera profesional del postulante']);
        // Permission::create(['name' => 'update_postulants', 'description' => 'Actualizar postulantes']);
        // Permission::create(['name' => 'search_postulants', 'description' => 'Buscar postulantes']);
        // Permission::create(['name' => 'delete_postulants', 'description' => 'Eliminar postulantes']);

        // Permission::create(['name' => 'upload_photos_temp', 'description' => 'Subir Fotos']);
        // Permission::create(['name' => 'delete_photos_temp', 'description' => 'Eliminar todas las fotos temporales']);

        // Permission::create(['name' => 'upload_enrollments_form', 'description' => 'Subir Fichas de inscripcion']);

        // Permission::create(['name' => 'view_payment_entities', 'description' => 'Ver entidades de pago']);
        // Permission::create(['name' => 'create_payment_entities', 'description' => 'Crear entidades de pago']);
        // Permission::create(['name' => 'show_detail_payment_entities', 'description' => 'Ver Detalles de entidades de pago']);
        // Permission::create(['name' => 'search_payment_entities', 'description' => 'Buscar entidades de pago']);
        // Permission::create(['name' => 'update_payment_entities', 'description' => 'Modificar entidades de pago']);
        // Permission::create(['name' => 'delete_payment_entities', 'description' => 'Eliminar entidades de pago']);

        // Permission::create(['name' => 'view_accounts', 'description' => 'Ver cuentas de pago']);
        // Permission::create(['name' => 'create_accounts', 'description' => 'Crear cuentas de pago']);
        // Permission::create(['name' => 'search_accounts', 'description' => 'Buscar cuentas de pago']);
        // Permission::create(['name' => 'update_accounts', 'description' => 'Modificar cuentas de pago']);
        // Permission::create(['name' => 'delete_accounts', 'description' => 'Eliminar cuentas de pago']);

        // Permission::create(['name' => 'view_payment_concepts', 'description' => 'Ver conceptos de pago']);
        // Permission::create(['name' => 'create_payment_concepts', 'description' => 'Crear conceptos de pago']);
        // Permission::create(['name' => 'search_payment_concepts', 'description' => 'Buscar conceptos de pago']);
        // Permission::create(['name' => 'update_payment_concepts', 'description' => 'Modificar conceptos de pago']);
        // Permission::create(['name' => 'delete_payment_concepts', 'description' => 'Eliminar conceptos de pago']);

        // Permission::create(['name' => 'view_headquarters', 'description' => 'Ver sedes de estudios']);
        // Permission::create(['name' => 'create_headquarters', 'description' => 'Crear sedes de estudios']);
        // Permission::create(['name' => 'search_headquarters', 'description' => 'Buscar sedes de estudios']);
        // Permission::create(['name' => 'update_headquarters', 'description' => 'Modificar sedes de estudios']);
        // Permission::create(['name' => 'delete_headquarters', 'description' => 'Eliminar sedes de estudios']);

        // Permission::create(['name' => 'view_career_headquarter', 'description' => 'Ver carreras por sedes de estudios']);
        // Permission::create(['name' => 'create_career_headquarter', 'description' => 'Asignar carreras por sedes de estudios']);
        // Permission::create(['name' => 'search_career_headquarter', 'description' => 'Buscar carreras por sede de estudios']);
        // Permission::create(['name' => 'update_career_headquarter', 'description' => 'Modificar carreras por sede de estudios']);
        // Permission::create(['name' => 'delete_career_headquarter', 'description' => 'Eliminar carreras por sedes de estudios']);

        // Permission::create(['name' => 'view_areas', 'description' => 'Ver áreas']);
        // Permission::create(['name' => 'create_areas', 'description' => 'Crear áreas']);
        // Permission::create(['name' => 'search_areas', 'description' => 'Buscar áreas']);
        // Permission::create(['name' => 'update_areas', 'description' => 'Modificar áreas']);
        // Permission::create(['name' => 'delete_areas', 'description' => 'Eliminar áreas']);

        // Permission::create(['name' => 'view_area_career', 'description' => 'Ver carreras por áreas']);
        // Permission::create(['name' => 'create_area_career', 'description' => 'Asignar carreras por áreas']);
        // Permission::create(['name' => 'search_area_career', 'description' => 'Buscar carreras por áreas']);
        // Permission::create(['name' => 'update_area_career', 'description' => 'Modificar carreras por áreas']);
        // Permission::create(['name' => 'delete_area_career', 'description' => 'Eliminar carreras por áreas']);

        // Permission::create(['name' => 'view_modalities', 'description' => 'Ver modalidades']);
        // Permission::create(['name' => 'create_modalities', 'description' => 'Crear modalidades']);
        // Permission::create(['name' => 'search_modalities', 'description' => 'Buscar modalidades']);
        // Permission::create(['name' => 'update_modalities', 'description' => 'Modificar modalidades']);
        // Permission::create(['name' => 'delete_modalities', 'description' => 'Eliminar modalidades']);

        // Permission::create(['name' => 'view_modality_requirements', 'description' => 'Ver requerimientos por modalidades']);
        // Permission::create(['name' => 'create_modality_requirements', 'description' => 'Asignar requerimientos por modalidades']);
        // Permission::create(['name' => 'search_modality_requirements', 'description' => 'Buscar requerimientos por modalidades']);
        // Permission::create(['name' => 'update_modality_requirements', 'description' => 'Modificar requerimientos por modalidades']);
        // Permission::create(['name' => 'delete_modality_requirements', 'description' => 'Eliminar requerimientos por modalidades']);

        // Permission::create(['name' => 'view_modality_payment_types', 'description' => 'Ver tipos de pagos por modalidades']);
        // Permission::create(['name' => 'create_modality_payment_types', 'description' => 'Asignar tipos de pagos por modalidades']);
        // Permission::create(['name' => 'search_modality_payment_types', 'description' => 'Buscar tipos de pagos por modalidades']);
        // Permission::create(['name' => 'update_modality_payment_types', 'description' => 'Modificar tipos de pagos por modalidades']);
        // Permission::create(['name' => 'delete_modality_payment_types', 'description' => 'Eliminar tipos de pagos por modalidades']);

        // Permission::create(['name' => 'view_payment_types', 'description' => 'Ver tipos de pagos']);
        // Permission::create(['name' => 'create_payment_types', 'description' => 'Crear tipos de pagos']);
        // Permission::create(['name' => 'search_payment_types', 'description' => 'Buscar tipos de pagos']);
        // Permission::create(['name' => 'update_payment_types', 'description' => 'Modificar tipos de pagos']);
        // Permission::create(['name' => 'delete_payment_types', 'description' => 'Eliminar tipos de pagos']);

        // Permission::create(['name' => 'view_requirements', 'description' => 'Ver requisitos']);
        // Permission::create(['name' => 'create_requirements', 'description' => 'Crear requisitos']);
        // Permission::create(['name' => 'search_requirements', 'description' => 'Buscar requisitos']);
        // Permission::create(['name' => 'update_requirements', 'description' => 'Modificar requisitos']);
        // Permission::create(['name' => 'delete_requirements', 'description' => 'Eliminar requisitos']);

        // Permission::create(['name' => 'view_questions', 'description' => 'Ver preguntas']);
        // Permission::create(['name' => 'create_questions', 'description' => 'Crear preguntas']);
        // Permission::create(['name' => 'search_questions', 'description' => 'Buscar preguntas']);
        // Permission::create(['name' => 'update_questions', 'description' => 'Modificar preguntas']);
        // Permission::create(['name' => 'delete_questions', 'description' => 'Eliminar preguntas']);

        // Permission::create(['name' => 'view_question_alternatives', 'description' => 'Ver alternativas por preguntas']);
        // Permission::create(['name' => 'create_question_alternatives', 'description' => 'crear alternativas por preguntas']);
        // Permission::create(['name' => 'search_question_alternatives', 'description' => 'Buscar alternativas por preguntas']);
        // Permission::create(['name' => 'update_question_alternatives', 'description' => 'Modificar alternativas por preguntas']);
        // Permission::create(['name' => 'delete_question_alternatives', 'description' => 'Eliminar alternativas por preguntas']);

        // Permission::create(['name' => 'view_schools', 'description' => 'Ver colegios']);
        // Permission::create(['name' => 'create_schools', 'description' => 'Crear colegios']);
        // Permission::create(['name' => 'search_schools', 'description' => 'Buscar colegios']);
        // Permission::create(['name' => 'update_schools', 'description' => 'Modificar colegios']);
        // Permission::create(['name' => 'delete_schools', 'description' => 'Eliminar colegios']);

        // Permission::create(['name' => 'view_ubigeos', 'description' => 'Ver ubigeos']);
        // Permission::create(['name' => 'create_ubigeos', 'description' => 'Crear ubigeos']);
        // Permission::create(['name' => 'search_ubigeos', 'description' => 'Buscar ubigeos']);
        // Permission::create(['name' => 'update_ubigeos', 'description' => 'Modificar ubigeos']);
        // Permission::create(['name' => 'delete_ubigeos', 'description' => 'Eliminar ubigeos']);

        // Permission::create(['name' => 'view_native_languages', 'description' => 'Ver idiomas nativos']);
        // Permission::create(['name' => 'create_native_languages', 'description' => 'Crear idiomas nativos']);
        // Permission::create(['name' => 'search_native_languages', 'description' => 'Buscar idiomas nativos']);
        // Permission::create(['name' => 'update_native_languages', 'description' => 'Modificar idiomas nativos']);
        // Permission::create(['name' => 'delete_native_languages', 'description' => 'Eliminar idiomas nativos']);

        // Permission::create(['name' => 'view_foreign_languages', 'description' => 'Ver idiomas extrangeros']);
        // Permission::create(['name' => 'create_foreign_languages', 'description' => 'Crear idiomas extrangeros']);
        // Permission::create(['name' => 'search_foreign_languages', 'description' => 'Buscar idiomas extrangeros']);
        // Permission::create(['name' => 'update_foreign_languages', 'description' => 'Modificar idiomas extrangeros']);
        // Permission::create(['name' => 'delete_foreign_languages', 'description' => 'Eliminar idiomas extrangeros']);

        // Permission::create(['name' => 'view_disabilities', 'description' => 'Ver discapacidades']);
        // Permission::create(['name' => 'create_disabilities', 'description' => 'Crear discapacidades']);
        // Permission::create(['name' => 'search_disabilities', 'description' => 'Buscar discapacidades']);
        // Permission::create(['name' => 'update_disabilities', 'description' => 'Modificar discapacidades']);
        // Permission::create(['name' => 'delete_disabilities', 'description' => 'Eliminar discapacidades']);

        // Permission::create(['name' => 'view_nationalities', 'description' => 'Ver nacionalidades']);
        // Permission::create(['name' => 'create_nationalities', 'description' => 'Crear nacionalidades']);
        // Permission::create(['name' => 'search_nationalities', 'description' => 'Buscar nacionalidades']);
        // Permission::create(['name' => 'update_nationalities', 'description' => 'Modificar nacionalidades']);
        // Permission::create(['name' => 'delete_nationalities', 'description' => 'Eliminar nacionalidades']);

        // Permission::create(['name' => 'view_countries', 'description' => 'Ver paises']);
        // Permission::create(['name' => 'create_countries', 'description' => 'Crear paises']);
        // Permission::create(['name' => 'search_countries', 'description' => 'Buscar paises']);
        // Permission::create(['name' => 'update_countries', 'description' => 'Modificar paises']);
        // Permission::create(['name' => 'delete_countries', 'description' => 'Eliminar paises']);

        // Permission::create(['name' => 'view_places', 'description' => 'Ver lugares']);
        // Permission::create(['name' => 'create_places', 'description' => 'Crear lugares']);
        // Permission::create(['name' => 'search_places', 'description' => 'Buscar lugares']);
        // Permission::create(['name' => 'update_places', 'description' => 'Modificar lugares']);
        // Permission::create(['name' => 'delete_places', 'description' => 'Eliminar lugares']);

        // Permission::create(['name' => 'view_document_types', 'description' => 'Ver tipos de documentos']);
        // Permission::create(['name' => 'create_document_types', 'description' => 'Crear tipos de documentos']);
        // Permission::create(['name' => 'search_document_types', 'description' => 'Buscar tipos de documentos']);
        // Permission::create(['name' => 'update_document_types', 'description' => 'Modificar tipos de documentos']);
        // Permission::create(['name' => 'delete_document_types', 'description' => 'Eliminar tipos de documentos']);

        // Permission::create(['name' => 'view_process', 'description' => 'Ver procesos']);
        // Permission::create(['name' => 'create_process', 'description' => 'Crear procesos']);
        // Permission::create(['name' => 'search_process', 'description' => 'Buscar procesos']);
        // Permission::create(['name' => 'update_process', 'description' => 'Modificar procesos']);
        // Permission::create(['name' => 'delete_process', 'description' => 'Eliminar procesos']);

        // Permission::create(['name' => 'view_process_vacancies', 'description' => 'Ver vacantes por procesos']);
        // Permission::create(['name' => 'create_process_vacancies', 'description' => 'guardar vacantes por procesos']);
        // Permission::create(['name' => 'update_process_vacancies', 'description' => 'Modificar vacantes por procesos']);
        // Permission::create(['name' => 'delete_process_vacancies', 'description' => 'Eliminar vacantes por procesos']);

        // Permission::create(['name' => 'view_places', 'description' => 'Ver lugares']);
        // Permission::create(['name' => 'create_places', 'description' => 'Crear lugares']);
        // Permission::create(['name' => 'search_places', 'description' => 'Buscar lugares']);
        // Permission::create(['name' => 'update_places', 'description' => 'Modificar lugares']);
        // Permission::create(['name' => 'delete_places', 'description' => 'Eliminar lugares']);
    }
}
