<template>
  <div class="k-block-lead-wrapper" @dblclick.stop>
    <k-writer-input
      :inline="true"
      :marks="false"
      :placeholder="placeholder"
      :value="content.text"
      :class="['k-block-type-text-input k-block-lead k-writer k-writer-input', content.size, content.text_transform, content.text_align]"
      @input="update({ text: $event })"
    />
  </div>
</template>

<script>
export default {
  computed: {
    placeholder() {
      return this.field('text')?.placeholder || 'Écrire un paragraphe …';
    }
  }
};
</script>

<style lang="less">
.k-block-lead-wrapper {
  .k-block-lead {
    font-size: 1rem;

    &.canon {
      font-size: 1.75rem;
    }

    &.parangon {
      font-size: 1.5rem;
    }

    &.headline {
      font-size: 1.25rem;
    }

    &.lead {
      font-size: 1.125rem;
    }

    &.cicero {
      font-size: 1rem;
    }

    &.small-print {
      font-size: 0.875rem;
    }

    &.pearl {
      font-size: 0.75rem;
    }

    &.capitalize {
      text-transform: capitalize;
    }

    &.uppercase {
      text-transform: uppercase;
    }

    &.lowercase {
      text-transform: lowercase;
    }

    &.unset {
      text-transform: unset;
    }

    &.left {
      text-align: left;
    }

    &.center {
      text-align: center;
    }

    &.right {
      text-align: right;
    }

    &.justify {
      text-align: justify;
    }
  }
}
</style>
