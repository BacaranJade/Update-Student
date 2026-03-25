<?php 

namespace App\Http\Controllers;

use App\Services\StudentService;
use Illuminate\Http\Request;

class StudentController 
{
    public function __construct(
        private StudentService $students
    ){}

    public function show(){
        return $this->students->get();
    }

    public function create(Request $request){
        $data = $request->only(['name', 'age', 'address']);

        return $this->students->create($data);
    }

    public function delete($id){
        return $this->students->delete($id);
    }

    // update to do
    public function update(Request $request, $id)
{
    try {
        $student = $this->studentService->update($id, $request->all());

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => $student
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 400);
    }
}

}