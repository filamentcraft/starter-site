<?php

declare(strict_types=1);

namespace App\Blueprints\Pages;

use FilamentCraft\Sections\Builtin\FormSection;
use FilamentCraft\Sections\Builtin\LocationsSection;

final class ContactPage extends Page
{
    public function name(): string
    {
        return 'Contact';
    }

    public function slug(): string
    {
        return 'contact';
    }

    public function description(): string
    {
        return 'Book a free survey with Northbay Joinery within 40 miles of Edinburgh, or visit the Leith workshop.';
    }

    public function sections(): array
    {
        return [
            $this->section(FormSection::class, [
                'heading' => 'Book a survey',
                'subheading' => 'Tell us which room, roughly what you have in mind and where you are. A few phone photos help more than you would think. We reply within two working days.',
                'form_name' => 'Survey request',
                'button_label' => 'Send request',
                'after_submit' => 'message',
                'success_message' => 'Thank you. One of the joiners will be in touch within two working days.',
            ], [
                ['id' => 'name', 'type' => 'text', 'settings' => ['label' => 'Your name', 'width' => 'half', 'required' => true]],
                ['id' => 'email', 'type' => 'email', 'settings' => ['label' => 'Email', 'width' => 'half', 'required' => true]],
                ['id' => 'phone', 'type' => 'phone', 'settings' => ['label' => 'Phone', 'width' => 'half', 'help' => 'Optional. Handy for arranging the survey.']],
                ['id' => 'postcode', 'type' => 'text', 'settings' => ['label' => 'Postcode', 'placeholder' => 'EH6 5JX', 'width' => 'half', 'required' => true]],
                ['id' => 'project', 'type' => 'select', 'settings' => ['label' => 'What are we making?', 'options' => "A kitchen\nA staircase\nA library or built-ins\nA table\nSomething else", 'width' => 'half', 'required' => true]],
                ['id' => 'budget', 'type' => 'select', 'settings' => ['label' => 'Rough budget', 'options' => "Under £5,000\n£5,000 to £15,000\n£15,000 to £30,000\nOver £30,000\nNot sure yet", 'width' => 'half']],
                ['id' => 'message', 'type' => 'textarea', 'settings' => ['label' => 'The room and the idea', 'placeholder' => 'Which room, rough sizes, and anything you already like or dislike.', 'width' => 'full', 'required' => true]],
                ['id' => 'photos', 'type' => 'file', 'settings' => ['label' => 'Photos of the room', 'kinds' => 'images', 'max_mb' => '10', 'width' => 'full', 'help' => 'Optional. A few phone photos of the walls and floor.']],
                ['id' => 'consent', 'type' => 'consent', 'settings' => ['label' => 'Keep my details to answer this request.', 'policy_label' => '', 'policy_url' => '', 'required' => true, 'width' => 'full']],
            ]),

            $this->section(LocationsSection::class, [
                'eyebrow' => '',
                'title' => 'The workshop.',
                'intro' => 'Visitors are welcome by appointment and on the first Saturday of every month, 10:00 to 14:00.',
                'layout' => 'split',
                'align' => 'start',
            ], $this->blocks('location', [
                [
                    'name' => 'Northbay Joinery',
                    'lat' => '55.9738',
                    'lng' => '-3.1747',
                    'address' => "Unit 4, Bangor Road\nLeith, Edinburgh EH6 5JX",
                    'phone' => '+44 131 555 0192',
                    'email' => 'workshop@northbayjoinery.example',
                    'hours' => 'Mon–Fri, 7:30–16:30',
                ],
            ])),
        ];
    }
}
