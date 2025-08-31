<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;



class studentController extends Controller
{

    public function index(){

        $students = Student::all();

        if($students->isEmpty()){
            $data = ['message'=>
                'No se encontraron estudiantes',
                'status'=>200
            ];

            return response()->json($data,404);
        }

        return response()->json($students,200);
    }

    public function store(Request $request){


        //Creamos el validador
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:student',
            'phone' => 'required|digits:10',
            'language' => 'required|in:English,Spanish,French'
        ]);

        // verificamos que el validador falle
        if($validator->fails()){
            $data = [
                'message' => 'Error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data,400);
        }

        // Se crea al estudiante despues de validar
        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'language' => $request->language
        ]);

        //damos retroalimentacion al usuario si no se creo el estudiante
        if(!$student){
            $data = [
                'message' => 'Error al crear el estudiante',
                'status' => 500
            ];
            return response()->json($data,500);
        }

        //retornamos el estudiante creado
        $data = [
            'message' => 'Estudiante creado exitosamente',
            'student' => $student,
            'status' => 201
        ];
        return response()->json($data,201);

    }

    public function show($id){
        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data,404);
        }

        $data = [
            'message' => 'Estudiante encontrado',
            'student' => $student,
            'status' => 200
        ];
        return response()->json($data,200);

    }

    public function destroy($id){

        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data,404);
        }

        $student->delete();

        $data = [
            'message' => 'Estudiante eliminado exitosamente',
            'status' => 200
        ];
        return response()->json($data,200);

    }

    public function update(Request $request, $id){

        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data,404);
        }

        //Creamos el validador
        $validator = validator::make($request->all(), [
            'name' => 'required', //campos que requiere
            'email' => 'required|email',
            'phone' => 'required',
            'language' => 'required'
        ]);

        // verificamos que el validador falle
        if($validator->fails()){
            $data = [
                'message' => 'Error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data,400);
        }

        // Se actualiza al estudiante despues de validar
        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'language' => $request->language
        ]);


        //retornamos el estudiante actualizado
        $data = [
            'message' => 'Estudiante actualizado exitosamente',
            'student' => $student,
            'status' => 200
        ];
        return response()->json($data,200);

    }

    public function partialUpdate(Request $request, $id){

        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data,404);
        }

        //EL VALIDADOR CAMBIA A QUE AVECES DEBE ESTAR PRESENTE
        $validator = validator::make($request->all(), [
            'name' =>   'max:255',
            'email' => 'sometimes|required|email|unique:student,email,'.$student->id,
            'phone' => 'digits:10',
            'language' => 'in:English,Spanish,French'
        ]);

        // verificamos que el validador falle
        if($validator->fails()){
            $data = [
                'message' => 'Error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data,400);
        }

        // Se actualiza al estudiante despues de validar
        if($request->has('name')){
            $student->name = $request->name;
        }
        if($request->has('email')){
            $student->email = $request->email;
        }
        if($request->has('phone')){
            $student->phone = $request->phone;
        }
        if($request->has('language')){
            $student->language = $request->language;
        }

        $student->save();

        //retornamos el estudiante actualizado
        $data = [
            'message' => 'Estudiante actualizado exitosamente',
            'student' => $student,
            'status' => 200
        ];
        return response()->json($data,200);
    }

}
