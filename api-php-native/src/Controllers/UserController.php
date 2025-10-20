<?php
class UserController {
    public function index() {
        $data = [
            ["id" => 1, "name" => "Admin"],
            ["id" => 2, "name" => "Novi"]
        ];

        header("Content-Type: application/json");
        echo json_encode(["success" => true, "data" => $data]);
    }

    public function show($id) {
        $user = ["id" => (int)$id, "name" => "User $id"];

        header("Content-Type: application/json");
        echo json_encode(["success" => true, "data" => $user]);
    }
}
