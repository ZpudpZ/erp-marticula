<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Curso;
use App\Models\PlanEstudio;

class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plan = PlanEstudio::first();
        $planId = $plan->id;

        //ciclo 1
        $comArg = Curso ::create (['codigo' => 'EG101', 'nombre' => strtoupper('Comprension y Argumentación'), 'creditos' => 4, 'horas_teoricas' => 3, 'horas_practicas' => 2, 'ciclo' => 1, 'plan_estudios_id' => $planId]);
        $penRac = Curso::create (['codigo'=>'EG102', 'nombre' => strtoupper('Pensamiento Racional y Etica'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 1, 'plan_estudios_id' => $planId]);
        $matBas = Curso::create (['codigo' => 'EG103', 'nombre' => strtoupper('Matematica Basica'), 'creditos' => 4, 'horas_teoricas' => 3, 'horas_practicas' => 2, 'ciclo' => 1, 'plan_estudios_id' => $planId]);
        $tallEmp = Curso::create (['codigo'=> 'EG104', 'nombre' => strtoupper('Taller de Innovacion y Emprendimiento'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 1, 'plan_estudios_id' => $planId]);
        $ecoSos = Curso::create(['codigo' => 'EG105', 'nombre' => strtoupper('Ecologia y Desarrollo Sostenible'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 1, 'plan_estudios_id' => $planId]);
        $penCom = Curso::create (['codigo' => 'SIS201', 'nombre' => strtoupper('Pensamiento Computacional'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 1, 'plan_estudios_id' => $planId]);
        $intSis = Curso::create (['codigo' => 'SIS202', 'nombre' => strtoupper('Introduccion a la Ingenieria de Sistemas'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 1, 'plan_estudios_id' => $planId]);

        //ciclo 2
        $segDef = Curso::create (['codigo' => 'EG119', 'nombre' => strtoupper('Seguridad y Defensa Nacional'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 2, 'plan_estudios_id' => $planId]);
        $actDep = Curso::create (['codigo' => 'EG116', 'nombre' => strtoupper('Actividades Fisicas y Deportes Para la Salud'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 2, 'plan_estudios_id' => $planId]);
        $ingBas = Curso::create (['codigo' => 'HUM203', 'nombre' => strtoupper('Ingles Basico I'), 'creditos' => 3, 'horas_teoricas' => 3, 'horas_practicas' => 0, 'ciclo' => 2, 'plan_estudios_id' => $planId]);
        $calDif = Curso::create (['codigo' => 'EG111', 'nombre' => strtoupper('Calculo Diferencial'), 'creditos' => 4, 'horas_teoricas' => 3, 'horas_practicas' => 2, 'ciclo' => 2, 'plan_estudios_id' => $planId]);
        $fis1 = Curso::create(['codigo' => 'EG112', 'nombre' => strtoupper('Fisica I'), 'creditos' => 4, 'horas_teoricas' => 3, 'horas_practicas' => 2, 'ciclo' => 2, 'plan_estudios_id' => $planId]);
        $poo1 = Curso::create (['codigo' => 'SIS204', 'nombre' => strtoupper('Programacion Orientada a Objetos I'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 2, 'plan_estudios_id' => $planId]);
        $estDis = Curso::create (['codigo' => 'SIS205', 'nombre' => strtoupper('Estructuras Discreatas'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 2, 'plan_estudios_id' => $planId]);

        $calDif->prerrequisitos()->attach($matBas->id);
        $poo1->prerrequisitos()->attach($penCom->id);
        $estDis->prerrequisitos()->attach($penCom->id);

        //ciclo 3
        $poo2 = Curso::create (['codigo' => 'SIS206', 'nombre' => strtoupper('Programacion Orientada a Objetos II'), 'creditos' => 4, 'horas_teoricas' => 3, 'horas_practicas' => 2, 'ciclo' => 3, 'plan_estudios_id' => $planId]);
        $sisDig = Curso::create (['codigo' => 'SIS301', 'nombre' => strtoupper('Sistemas Electronicos y Digitales'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 3, 'plan_estudios_id' => $planId]);
        $desPlat1 = Curso::create (['codigo' => 'SIS302' ,'nombre' => strtoupper('Desarrollo Basado en Plataformas I'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 3, 'plan_estudios_id' => $planId]);
        $ingTec = Curso::create (['codigo' => 'HUM207', 'nombre' => strtoupper('Ingles Tecnico'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 3, 'plan_estudios_id' => $planId]);
        $fis2 = Curso::create (['codigo' => 'FIS208', 'nombre' => strtoupper('Fisica II'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 3, 'plan_estudios_id' => $planId]);
        $calInt = Curso::create (['codigo' => 'MAT209', 'nombre' => strtoupper('Calculo Integral'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 3, 'plan_estudios_id' => $planId]);
        $est = Curso::create (['codigo' => 'EG110', 'nombre' => strtoupper('Estadistica'), 'creditos' => 4, 'horas_teoricas' => 3, 'horas_practicas' => 2, 'ciclo' => 3, 'plan_estudios_id' => $planId]);

        $poo2->prerrequisitos()->attach($poo1->id);
        $desPlat1->prerrequisitos()->attach($penCom->id);
        $ingTec->prerrequisitos()->attach($ingBas->id);
        $fis2->prerrequisitos()->attach($fis1->id);
        $calInt->prerrequisitos()->attach($calDif->id);

        //ciclo 4
        $algEst = Curso::create (['codigo' => 'SIS210', 'nombre' => strtoupper('Algoritmos y Estructuras de Datos'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 2, 'ciclo' => 4, 'plan_estudios_id' => $planId]);
        $teoCompt = Curso::create (['codigo' => 'SIS211', 'nombre' => strtoupper('Teoria de la Computacion'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 4, 'plan_estudios_id' => $planId]);
        $bd1 = Curso::create (['codigo' => 'SIS303', 'nombre' => strtoupper('Base de Datos I'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 4, 'plan_estudios_id' => $planId]);
        $calVect = Curso::create(['codigo' => 'MAT212', 'nombre' => strtoupper('Calculo Vectorial'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 4, 'plan_estudios_id' => $planId]);
        $algLin = Curso::create (['codigo' => 'MAT213', 'nombre' => strtoupper('Algebra Lineal'), 'creditos' => 4, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 4, 'plan_estudios_id' => $planId]);
        $desPlat2 = Curso::create (['codigo' => 'SIS304', 'nombre'  => strtoupper('Desarrollo Basado en Plataformas II'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 4, 'plan_estudios_id' => $planId]);
        $arqComp = Curso::create (['codigo' => 'SIS305', 'nombre' => strtoupper('Arquitectura de Computadoras'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 4, 'plan_estudios_id' => $planId]);

        $algEst->prerrequisitos()->attach($poo2->id);
        $teoCompt->prerrequisitos()->attach($poo1->id);
        $bd1->prerrequisitos()->attach($poo1->id);
        $calVect->prerrequisitos()->attach($calInt->id);
        $algLin->prerrequisitos()->attach($matBas->id);
        $desPlat2->prerrequisitos()->attach($desPlat1->id);
        $arqComp->prerrequisitos()->attach($sisDig->id);

        //ciclo 5
        $ada = Curso::create (['codigo' => 'SIS214', 'nombre' => strtoupper('Analisis y Diseño de Algoritmos'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 2, 'ciclo' => 5, 'plan_estudios_id' => $planId]);
        $bd2 =Curso::create (['codigo' => 'SIS306', 'nombre' => strtoupper('Base de Datos II'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 5, 'plan_estudios_id' => $planId]);
        $ingSoft = Curso::create (['codigo' => 'SIS307', 'nombre' => strtoupper('Ingenieria de Software'), 'creditos' => 4, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 5, 'plan_estudios_id' => $planId]);
        $sisOpe = Curso::create (['codigo' => 'SIS215', 'nombre' => strtoupper('Sistemas Operativos'), 'creditos' => 4, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 5, 'plan_estudios_id' => $planId]);
        $comp = Curso::create (['codigo' => 'SIS216', 'nombre' => strtoupper('Compiladores'), 'creditos' => 4, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 5, 'plan_estudios_id' => $planId]);
        $metNum = Curso::create (['codigo' => 'SIS217', 'nombre' => strtoupper('Metodos Numericos'), 'creditos' => 4, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 5, 'plan_estudios_id' => $planId]);
        $ideCont = Curso::create (['codigo' => 'SOC218', 'nombre' => strtoupper('Ideologias Contemporaneas'), 'creditos' => 4, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 5, 'plan_estudios_id' => $planId]);

        $ada->prerrequisitos()->attach($algEst->id);
        $bd2->prerrequisitos()->attach($bd1->id);
        $ingSoft->prerrequisitos()->attach($bd1->id);
        $sisOpe->prerrequisitos()->attach($bd1->id);
        $comp->prerrequisitos()->attach($arqComp->id);
        $metNum->prerrequisitos()->attach($teoCompt->id);

        //ciclo 6
        $sisDat = Curso::create (['codigo' => 'SIS308', 'nombre' => strtoupper('Sistemas de Comunicacion de Datos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 6, 'plan_estudios_id' => $planId]);
        $progComp = Curso::create (['codigo' => 'SIS219', 'nombre' => strtoupper('Programacion Competitiva'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 6, 'plan_estudios_id' => $planId]);
        $eda = Curso::create (['codigo' => 'SIS220', 'nombre' => strtoupper('Estruturas de Datos Avanzados'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 2, 'ciclo' => 6, 'plan_estudios_id' => $planId]);
        $sisInf = Curso::create (['codigo' => 'SIS309', 'nombre' => strtoupper('Sistemas de Informacion'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 6, 'plan_estudios_id' => $planId]);
        $invOp = Curso::create (['codigo' => 'SIS221', 'nombre' => strtoupper('Investigacion de Operaciones'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 6, 'plan_estudios_id' => $planId]);
        $ingProc = Curso::create (['codigo' => 'SIS222', 'nombre' => strtoupper('Ingenieria de Procesos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 6, 'plan_estudios_id' => $planId]);
        $teoDat = Curso::create (['codigo' => 'SIS223', 'nombre' => strtoupper('Teoria y Ciencia de Datos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 6, 'plan_estudios_id' => $planId]);

        $sisDat->prerrequisitos()->attach($sisOpe->id);
        $progComp->prerrequisitos()->attach($ada->id);
        $eda->prerrequisitos()->attach($ada->id);
        $sisInf->prerrequisitos()->attach($bd1->id);
        $teoDat->prerrequisitos()->attach($intSis->id);

        //ciclo 7
        $intHC = Curso::create (['codigo' => 'SIS310', 'nombre' => strtoupper('Interaccion Humano Computador'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 7, 'plan_estudios_id' => $planId]);
        $lenProg = Curso::create (['codigo' => 'SIS224', 'nombre' => strtoupper('Lenguajes de Programacion'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 7, 'plan_estudios_id' => $planId]);
        $compDis = Curso::create (['codigo' => 'SIS225', 'nombre' => strtoupper('Computacion Paralela y Distribuida'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 7, 'plan_estudios_id' => $planId]);
        $compGraf = Curso::create (['codigo' => 'SIS226', 'nombre' => strtoupper('Computacion Grafica'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 7, 'plan_estudios_id' => $planId]);
        $ia = Curso::create (['codigo' => 'SIS311', 'nombre' => strtoupper('Inteligencia Artificial'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 2, 'ciclo' => 7, 'plan_estudios_id' => $planId]);
        $progVid = Curso::create (['codigo' => 'SIS227', 'nombre' => strtoupper('Programacion de VideoJuegos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 7, 'plan_estudios_id' =>$planId]);
        $admSis = Curso::create (['codigo' => 'SIS312', 'nombre' => strtoupper('Administracion de Sistemas de Comunicacion de Datos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 7, 'plan_estudios_id' => $planId]);

        $intHC->prerrequisitos()->attach($sisInf->id);
        $lenProg->prerrequisitos()->attach($teoCompt->id);
        $compDis->prerrequisitos()->attach($ada->id);
        $compGraf->prerrequisitos()->attach($eda->id);
        $ia->prerrequisitos()->attach($eda->id);
        $progVid->prerrequisitos()->attach($ada->id);
        $admSis->prerrequisitos()->attach($sisDat->id);

        //ciclo 8
        $formEmp = Curso::create (['codigo' => 'SIS228', 'nombre' => strtoupper('Formacion de Empresas de Base Tecnologica'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 8, 'plan_estudios_id' => $planId]);
        $formProy = Curso::create (['codigo' => 'SIS229', 'nombre' => strtoupper('Formulacion y Gestion de Proyectos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 8, 'plan_estudios_id' => $planId]);
        $segSis = Curso::create (['codigo' => 'SIS313', 'nombre' => strtoupper('Seguridad en Sistemas Informaticos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 8, 'plan_estudios_id' => $planId]);
        $iot = Curso::create (['codigo' => 'SIS314', 'nombre' => strtoupper('Internet de las Cosas'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 8, 'plan_estudios_id' => $planId]);
        $redNeu = Curso::create (['codigo' => 'SIS315', 'nombre' => strtoupper('Redes Neuronales'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 4, 'ciclo' => 8, 'plan_estudios_id' => $planId]);
        $modeSis = Curso::create (['codigo' => 'SIS230', 'nombre' => strtoupper('Modelado Sistemico y Simulacion'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 8, 'plan_estudios_id' => $planId]);
        $invSis = Curso::create (['codigo' => 'SIS231', 'nombre' => strtoupper('Investigacion en Ingenieria de Sistemas'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 8, 'plan_estudios_id' => $planId]);

        $formEmp->prerrequisitos()->attach($tallEmp->id);
        $redNeu->prerrequisitos()->attach($ia->id);
        $modeSis->prerrequisitos()->attach($teoDat->id);

        //ciclo 9
        $proyTes = Curso::create (['codigo' => 'SIS232', 'nombre' => strtoupper('Proyecto de Tesis en Ingenieria de Sistemas'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 9, 'plan_estudios_id' => $planId]);
        $aprProf = Curso::create(['codigo' => 'SIS319', 'nombre' => strtoupper('Aprendizaje Profundo'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 9, 'plan_estudios_id' => $planId]);
        $aprMaq = Curso::create (['codigo' => 'SIS320', 'nombre' => strtoupper('Aprendizaje Maquina'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 9, 'plan_estudios_id' => $planId]);
        $procLeng = Curso::create (['codigo' => 'SIS321', 'nombre' => strtoupper('Procesamiento de Lenguaje Natural'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 9, 'plan_estudios_id' => $planId]);
        $cienDat = Curso::create (['codigo' => 'SIS322', 'nombre' => strtoupper('Ciencia de Datos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 9, 'plan_estudios_id' => $planId]);
        $anaDat = Curso::create (['codigo' => 'SIS323', 'nombre' => strtoupper('Analisis de Datos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 9, 'plan_estudios_id' => $planId]);

        //Electivos I
        $audSisC = Curso::create ([
            'codigo' => '316', 'nombre' => strtoupper('Auditoria en Sistemas Computacionales'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 2, 'ciclo' => 9, 'plan_estudios_id' => $planId,
            'es_electivo' => true, 'ruta_electiva' => strtoupper('Auditoria_Ciberseguridad')]);
        $topCib1 = Curso::create([
            'codigo' => 'SIS317', 'nombre' => strtoupper('Topicos de Ciberseguridad I'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 2, 'ciclo' => 9, 'plan_estudios_id' => $planId,
            'es_electivo' => true, 'ruta_electiva' => strtoupper('Ciberseguridad')]);
        $topSisI = Curso::create ([
            'codigo' => 'SIS318', 'nombre' => strtoupper('Topicos en Sistemas de Informacion'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 2, 'ciclo' => 9, 'plan_estudios_id' => $planId,
            'es_electivo' => true, 'ruta_electiva' => strtoupper('Sistemas_Informacion')]);

        $audSisC->prerrequisitos()->attach($segSis->id);

        $proyTes->prerrequisitos()->attach($invSis->id);
        $aprProf->prerrequisitos()->attach($redNeu->id);
        $aprMaq->prerrequisitos()->attach($redNeu->id);
        $procLeng->prerrequisitos()->attach($redNeu->id);

        //ciclo 10
        $trabInv = Curso::create (['codigo' => 'SIS233', 'nombre' => strtoupper('Trabajo de Investigacion'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 10, 'plan_estudios_id' => $planId]);
        $prac = Curso::create(['codigo' => 'SIS234', 'nombre' => strtoupper('Practica Pre-Profesional'), 'creditos' => 2, 'horas_teoricas' => 0, 'horas_practicas' => 4, 'ciclo' => 10, 'plan_estudios_id' => $planId]);
        $sisRec = Curso::create (['codigo' => 'SIS327', 'nombre' => strtoupper('Sistemas de Recomendacion'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 10, 'plan_estudios_id' => $planId]);
        $visDat = Curso::create (['codigo' => 'SIS328', 'nombre' => strtoupper('Visualizacion de Datos'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 10, 'plan_estudios_id' => $planId]);
        $visArt = Curso::create (['codigo' => 'SIS329', 'nombre' => strtoupper('Vision Artificial'), 'creditos' => 5, 'horas_teoricas' => 4, 'horas_practicas' => 2, 'ciclo' => 10, 'plan_estudios_id' => $planId]);
        $rob = Curso::create (['codigo' => 'SIS330', 'nombre' => strtoupper('Robotica'), 'creditos' => 3, 'horas_teoricas' => 2, 'horas_practicas' => 2, 'ciclo' => 10, 'plan_estudios_id' => $planId]);

        //Electivos II
        $arqProt = Curso::create([
            'codigo' => 'SIS324', 'nombre' => strtoupper('Arquitectura de la Ciberseguridad y Proteccion de la Infraestructura Critica'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 10, 'plan_estudios_id' => $planId,
            'es_electivo' => true, 'ruta_electiva' => strtoupper('Auditoria_Ciberseguridad')]);
        $topCib2 = Curso::create([
            'codigo' => 'SIS325', 'nombre' => strtoupper('Topicos de Ciberseguridad II'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 10, 'plan_estudios_id' => $planId,
            'es_electivo' => true, 'ruta_electiva' => strtoupper('Ciberseguridad')]);
        $topSis2 = Curso::create ([
            'codigo' => 'SIS326', 'nombre' => strtoupper('Topicos en Sistemas de Informacion II'), 'creditos' => 4, 'horas_teoricas' => 4, 'horas_practicas' => 0, 'ciclo' => 10, 'plan_estudios_id' => $planId,
            'es_electivo' => true, 'ruta_electiva' => strtoupper('Sistemas_Informacion')]);

        $trabInv->prerrequisitos()->attach($proyTes->id);
        $sisRec->prerrequisitos()->attach($cienDat->id);
        $visDat->prerrequisitos()->attach($cienDat->id);
        $visArt->prerrequisitos()->attach($aprMaq->id);
        $rob->prerrequisitos()->attach($aprMaq->id);
    }
}
