<?php

namespace MkMage\SalesRepresentative\Api\Data\SalesRepInterface;

interface SalesRepInterface
{

    const ENTITY_ID = 'entity_id';
    const NAME = 'name';
    const PHONE_NUMBER = 'phone_number';
    const SALESREP_EMAIL = 'salesrep_email';
    const STATUS = 'status';
    const ADDITIONAL_INFO = 'additonal_info';
    const AVATAR = 'avatar';


    /**
     * Get EntityId.
     *
     * @return int
     */
    public function getEntityId();

    /**
     * Set EntityId.
     */
    public function setEntityId($entityId);

    /**
     * Get Title.
     *
     * @return varchar
     */
    public function getName();

    /**
     * Set Title.
     */
    public function setName($name);

    /**
     * Get Sales Rep Email.
     *
     * @return varchar
     */
    public function getSalesrepEmail();

    /**
     * Set Sales rep Email.
     */
    public function setSalesrepEmail($salesRepEmail);



    /**
     * Get Phone number.
     *
     * @return varchar
     */
    public function getPhoneNumber();

    /**
     * Set Phone number.
     */
    public function setPhoneNumber($phoneNumber);


    /**
     * Get Phone number.
     *
     * @return varchar
     */
    public function getStatus();

    /**
     * Set Phone number.
     */
    public function setStatus($status);

    /**
     * Get Additional Info.
     *
     * @return varchar
     */
    public function getAdditionalInfo();

    /**
     * Set Additional Info.
     */
    public function setAdditionalInfo($addtionalInfo);
}
