<?php
namespace kernel\validate;
use Assert\Assert;
use Assert\InvalidArgumentException;
use bootstrap\application\context\context;

class validate
{
    private static $instance=null;
    private $Validation=null;
    private $errors=[];
    private function __construct($Validation){
        $this->check($Validation);
    }
    private function __clone(){}
    public static function validate($Validation){
        if (self::$instance==null){
            self::$instance=new self($Validation);
        }
        return self::$instance;
    }

    public function check($Validation){
        $input=context::get_request()->rawContent();

        foreach ($Validation as $key => $value) {
            $rules=explode('|',$value);
            foreach ($rules as $rule) {
               $status=$this->test($key,$rule,json_decode($input,true));

               if($status==false){
                   $this->errors[]=[$key=>$rule];
               }
            }
        }

    }












    private function required($assert)
    {
        try {
            $assert->notEmpty();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function string($assert)
    {
        try {
            $assert->string();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function int($assert)
    {
        try {
            $assert->integer();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function float($assert)
    {
        try {
            $assert->float();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function boolean($assert)
    {
        try {
            $assert->boolean();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function array($assert)
    {
        try {
            $assert->isArray();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function email($assert)
    {
        try {
            $assert->email();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function url($assert)
    {
        try {
            $assert->url();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function ip($assert)
    {
        try {
            $assert->ip();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function ipv4($assert)
    {
        try {
            $assert->ipv4();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function ipv6($assert)
    {
        try {
            $assert->ipv6();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function date($assert)
    {
        try {
            $assert->date();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function file($assert)
    {
        try {
            $assert->file();
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function min($assert, $param)
    {
        try {
            $assert->minLength((int)$param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function max($assert, $param)
    {
        try {
            $assert->maxLength((int)$param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function less($assert, $param)
    {
        try {
            $assert->lessThan((int)$param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function greater($assert, $param)
    {
        try {
            $assert->greaterThan((int)$param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function range($assert, $param)
    {
        try {

            [$min, $max] = array_map('trim', explode(',', $param));

            $assert->range((int)$min, (int)$max);

            return true;

        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function start_with($assert, $param)
    {
        try {
            $assert->startsWith($param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function end_with($assert, $param)
    {
        try {
            $assert->endsWith($param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function min_in_array($assert, $param)
    {
        try {
            $assert->minCount((int)$param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function max_in_array($assert, $param)
    {
        try {
            $assert->maxCount((int)$param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function count_in_array($assert, $param)
    {
        try {
            $assert->count((int)$param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    private function key_exist($assert, $param)
    {
        try {
            $assert->keyExists($param);
            return true;
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }


    public function test($key, $rule, $data)
    {
        $value = Assert::that($data[$key] ?? null);
        [$name, $param] = explode(':', $rule);
        return match (true) {

            $rule === 'required'          => $this->required($value),
            $rule === 'string'            => $this->string($value),
            $rule === 'int'               => $this->int($value),
            $rule === 'float'             => $this->float($value),
            $rule === 'boolean'           => $this->boolean($value),
            $rule === 'array'             => $this->array($value),

            $rule === 'email'             => $this->email($value),
            $rule === 'url'               => $this->url($value),
            $rule === 'ip'                => $this->ip($value),
            $rule === 'ipv4'              => $this->ipv4($value),
            $rule === 'ipv6'              => $this->ipv6($value),
            $rule === 'date'              => $this->date($value),
            $rule === 'file'              => $this->file($value),

            str_starts_with($rule, 'min:')             => $this->min($value, $param),
            str_starts_with($rule, 'max:')             => $this->max($value, $param),
            str_starts_with($rule, 'less:')            => $this->less($value, $param),
            str_starts_with($rule, 'greater:')         => $this->greater($value, $param),
            str_starts_with($rule, 'range:')           => $this->range($value, $param),

            str_starts_with($rule, 'min_in_array:')    => $this->min_in_array($value, $param),
            str_starts_with($rule, 'max_in_array:')    => $this->max_in_array($value, $param),
            str_starts_with($rule, 'count_in_array:')  => $this->count_in_array($value, $param),

            str_starts_with($rule, 'key_exist:')       => $this->key_exist($value, $param),

            str_starts_with($rule, 'start_with:')      => $this->start_with($value, $param),
            str_starts_with($rule, 'end_with:')        => $this->end_with($value, $param),

            default => throw new \InvalidArgumentException("Unknown validation rule: {$rule}"),
        };




    }

    public function failed(){
        return !empty($this->errors);
    }
    public function errors(){
        return $this->errors;
    }
}