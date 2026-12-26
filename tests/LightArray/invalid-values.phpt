--TEST--
Test that LightArray validates payload length and light levels
--SKIPIF--
<?php if(!extension_loaded('chunkutils2')) die('skip: extension not loaded'); ?>
--FILE--
<?php declare(strict_types=1);

use pocketmine\world\format\LightArray;

$cases = [
	fn() => new LightArray(""),
	fn() => new LightArray(str_repeat("\x00", 2047)),
	fn() => new LightArray(str_repeat("\x00", 2049)),
	fn() => LightArray::fill(-1),
	fn() => LightArray::fill(16),
	fn() => LightArray::fill(0)->set(0, 0, 0, -1),
	fn() => LightArray::fill(0)->set(0, 0, 0, 16),
	fn() => LightArray::fill(0)->isUniform(-1),
	fn() => LightArray::fill(0)->isUniform(16),
];

foreach($cases as $case){
	try{
		$case();
		echo "no error\n";
	}catch(\InvalidArgumentException $e){
		echo $e->getMessage(), "\n";
	}
}
?>
--EXPECT--
Payload size must be 2048 bytes, but got 0 bytes
Payload size must be 2048 bytes, but got 2047 bytes
Payload size must be 2048 bytes, but got 2049 bytes
Light level must be between 0 and 15
Light level must be between 0 and 15
Light level must be between 0 and 15
Light level must be between 0 and 15
Light level must be between 0 and 15
Light level must be between 0 and 15
