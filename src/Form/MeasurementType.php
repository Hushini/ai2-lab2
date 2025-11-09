<?php

namespace App\Form;

use App\Entity\Measurement;
use App\Entity\Location;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MeasurementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('location', EntityType::class, [
                'class' => Location::class,
                'choice_label' => 'city',
                'label' => 'Location',
                'placeholder' => 'Select location',
                'required' => false,
            ])
            ->add('date', DateType::class, [
                'label' => 'Date',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('temperature', NumberType::class, [
                'label' => 'Temperature (°C)',
                'required' => false,
            ])
            ->add('humidity', NumberType::class, [
                'label' => 'Humidity (%)',
                'required' => false,
            ])
            ->add('pressure', NumberType::class, [
                'label' => 'Pressure (hPa)',
                'required' => false,
            ])
            ->add('windspeed', NumberType::class, [
                'label' => 'Wind speed (km/h)',
                'required' => false,
            ])
            ->add('string', null, [
                'label' => 'Wind direction',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Measurement::class,
        ]);
    }
}
