<?php
namespace app\models\general;

/**
 * Поведение для отслеживания оригинальных значений атрибутов модели CActiveRecord.
 * Предоставляет функциональность, аналогичную _oldAttributes в {@see https://www.yiiframework.com/doc/api/2.0/yii-db-baseactiverecord#$oldAttributes-detail Yii2}.
 *
 * @property \CActiveRecord $owner Модель, к которой подключено поведение
 * @author Konstantin Zosimenko <pivasikkost@gmail.com>
 */
class OldAttributesBehavior extends \CActiveRecordBehavior
{
	private $_oldAttributes = [];

	public function afterFind($event): void
	{
		// Сохраняем старые значения после загрузки из БД
		$this->_oldAttributes = $this->getOwner()->getAttributes();
		parent::afterFind($event);
	}

	public function afterSave($event)
	{
		// После успешного сохранения синхронизируем старые атрибуты
		$this->_oldAttributes = $this->getOwner()->getAttributes();
		parent::afterSave($event);
	}

	public function getOldAttributes(): array
	{
		return $this->_oldAttributes;
	}

	public function getOldAttribute($name)
	{
		return $this->_oldAttributes[$name] ?? null;
	}

	public function isAttributeChanged($name): bool
	{
		return $this->getOwner()->$name !== $this->getOldAttribute($name);
	}

	/**
	 * Возвращает массив измененных атрибутов
	 * @param $names
	 * @return array
	 */
	public function getDirtyAttributes($names = null)
	{
		$current = $this->getOwner()->getAttributes();
		$dirty = array();

		foreach ($current as $name => $value) {
			if ($this->isAttributeChanged($name)) {
				if ($names === null || in_array($name, $names)) {
					$dirty[$name] = $value;
				}
			}
		}

		return $dirty;
	}
}
