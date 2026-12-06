 <?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        return response()->json(Author::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'phone_number' => 'nullable|string',
            'age' => 'required|integer',
            'email' => 'required|email|unique:authors,email',
        ]);
        $author = Author::create($data);
        return response()->json($author, 201);
    }

    public function show($id)
    {
        return response()->json(Author::findOrFail($id), 200);
    }

    public function update(Request $request, $id)
    {
        $author = Author::findOrFail($id);
        $data = $request->validate([
            'name' => 'sometimes|required|string',
            'phone_number' => 'nullable|string',
            'age' => 'sometimes|required|integer',
            'email' => 'sometimes|required|email|unique:authors,email,' . $author->id,
        ]);
        $author->update($data);
        return response()->json($author, 200);
    }

    public function destroy($id)
    {
        Author::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted'], 200);
    }
}