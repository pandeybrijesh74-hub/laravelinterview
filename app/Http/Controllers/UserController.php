<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use PDO;
use PDOException;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        \Log::info("Testing log");
        $users = User::all();
        dd($users);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $error = "";
        if(empty($request->username) || empty($request->email) || empty($request->password)) {
            $error .= "All fields are required";
        }
        if(!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $request->username)) {
            $error .= "Invalid username";
        }
        if(!filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            $error .= "Invalid email format";
        }
        if(strlen($request->password) < 8 || strlen($request->password) > 8) {
            $error .= "Password must be 8 characters long";
        }
        if(!empty($error)) {            
            return back()->withErrors(['msg' => $error]);
        }else{
            $name = $request->username;
            $password = password_hash($request->password, PASSWORD_BCRYPT);
            $email = $request->email;
        
            $pdo = new PDO("mysql:host=localhost;dbname=demo;charset=utf8mb4", "root", "root"); 
    
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            try {
                $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $email, $password]);
                echo "New record created successfully";   
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }   
        }               
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
