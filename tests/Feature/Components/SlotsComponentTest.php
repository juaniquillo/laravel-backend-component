<?php

declare(strict_types=1);

namespace Tests\Feature\Components;

use Juaniquillo\BackendComponents\Components\DefaultContentsComponent;
use Juaniquillo\BackendComponents\Components\PropsComponent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SlotsComponentTest extends TestCase
{
    #[Test]
    public function slots_can_be_stored_and_read(): void
    {
        $component = (new PropsComponent('tests.slots'))
            ->setSlot('trigger', 'Open')
            ->setSlots(['overview' => 'OverviewText']);

        $this->assertSame('Open', $component->getSlot('trigger'));
        $this->assertSame('OverviewText', $component->getSlot('overview'));
        $this->assertTrue($component->hasSlot('trigger'));
        $this->assertFalse($component->hasSlot('missing'));
        $this->assertNull($component->getSlot('missing'));
        $this->assertSame(
            ['trigger' => 'Open', 'overview' => 'OverviewText'],
            $component->getSlots()
        );
    }

    #[Test]
    public function slots_append_with_add_to_slot(): void
    {
        $component = (new PropsComponent('tests.slots'))
            ->addToSlot('trigger', 'First')
            ->addToSlot('trigger', 'Second');

        $this->assertSame(['First', 'Second'], $component->getSlot('trigger'));
    }

    #[Test]
    public function named_slots_render(): void
    {
        $component = (new PropsComponent('tests.slots'))
            ->setSlot('trigger', 'TriggerText')
            ->setSlot('overview', 'OverviewText')
            ->setContent('DefaultContent');

        $this->blade('{{ $component }}', ['component' => $component])
            ->assertSee('trigger:[TriggerText]', false)
            ->assertSee('overview:[OverviewText]', false)
            ->assertSee('default:DefaultContent', false);
    }

    #[Test]
    public function component_instances_render_in_slots(): void
    {
        $nested = (new PropsComponent('tests.props'))->setContent('NestedSlot');

        $component = (new PropsComponent('tests.slots'))
            ->setSlot('trigger', $nested);

        $this->blade('{{ $component }}', ['component' => $component])
            ->assertSee('NestedSlot');
    }

    #[Test]
    public function slots_are_processed_into_the_attribute_bag(): void
    {
        $component = (new PropsComponent('tests.slots'))
            ->setSlot('trigger', 'Open')
            ->setAttribute('id', 'save');

        $slots = $component->getAttributeBag()->getSlots();

        $this->assertArrayHasKey('trigger', $slots);
        $this->assertInstanceOf(DefaultContentsComponent::class, $slots['trigger']);
        $this->assertSame(['Open'], $slots['trigger']->getContents());
        $this->assertSame(
            ['id' => 'save'],
            $component->getAttributeBag()->getAttributesAndProps()
        );
    }

    #[Test]
    public function slots_stay_out_of_the_export(): void
    {
        $component = (new PropsComponent('tests.slots'))
            ->setSlot('trigger', 'Open')
            ->setContent('Body');

        $this->assertArrayNotHasKey('slots', $component->toArray());
    }
}
