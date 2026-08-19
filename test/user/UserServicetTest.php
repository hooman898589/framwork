<?php

class UserServicetTest extends \PHPUnit\Framework\TestCase
{
    public function test(): void
    {

        require_once __DIR__.'../../../handler/Api/Userhandeler.php';
        $client = new \GuzzleHttp\Client();
        $request=$client->request('PUT',"127.0.0.1:8000/users", [
           'json'=>[
               'id'=>1,
               'name'=>"hooman"
           ]
        ]);

        $body=json_decode($request->getBody()->getContents() , true);
        $statuscode=$request->getStatusCode();

        $this->assertEquals(200, $statuscode);
        $this->assertNotEmpty($body);
        $this->assertEquals(true , $body['status']);
    }
}