<?php 

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function status(){
        return response()->json(['status'=>'API is running'],200);
    }
    public function clients(){
        $clients = Client::paginate(10);
        return response()->json(['clients'=>$clients],200);
    }

    public function showClient($id){
        $client = Client::find($id);
        if($client){
            return response()->json(
                [
                    'message'=>'Client found',
                    'client'=>$client],200);
                }

        return response()->json(['message'=>'Client not found'],404);
    }

    public function createClient(Request $request){
        $credentials = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:clients,email',
        ]);

        $client = new Client();
        $client->name = $credentials['name'];
        $client->email = $credentials['email'];
        $client->created_at = now();
        $client->updated_at = now();
        $client->save();
        
        return response()->json([
            'message'=>'Client created successfully',
            'client'=>$client],201);
    }
    
    public function updateClient(Request $request , $id){

        $client = Client::find($id);

        if(!$client){
            return response()->json(['message'=>'Client not found'],404);
        }

        $credentials = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:clients,email',
        ]);

        $client->update([
            'name'=>$credentials['name'],
            'email'=>$credentials['email'],
        ]);
        
        return response()->json([
            'message'=>'Client updated successfully',
            'client'=>$client],201);
    }


    public function deleteClient($id){
        $client = Client::find($id);
        if(!$client){
            return response()->json(['message'=>'Client not found'],404);
        }
        $client->delete();
        return response()->json([
            'message'=>'Client deleted successfully',
            'client'=>$client
        ],200);
    }

}
