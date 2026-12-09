<template>
  <div class="k-block-rule">
    <span class="k-block-rule__label">{{ labelText }}</span>
    <div :class="spacingType"></div>
  </div>
</template>

<script>
export default {
  computed: {
    spacingType() {
      return this.content.selectType || this.content.selecttype || 'rule';
    },
    labelText() {
      const direction = this.content.marginDirection || this.content.margindirection || 'my';
      const size = this.content.marginSize || this.content.marginsize || 'default';
      return size !== 'default'
        ? `${this.spacingType} (${direction}-${size})`
        : this.spacingType;
    }
  }
};
</script>

<style lang="less" scoped>
.k-block-rule__label {
  display: inline-block;
  margin-bottom: 0.25rem;
  font-style: italic;
  color: grey;
}

.interspace {
  margin: 0 0 2rem;
}

.rule {
  width: 100%;
  height: 1px;
  border: 0 solid grey;
  border-top-width: 1px;
  margin: 2rem 0;
  padding: 0;
  display: block;
}
</style>
